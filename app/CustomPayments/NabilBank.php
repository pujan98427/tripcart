<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Jobs\NabilLog;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
use Exception;
use Illuminate\Support\Facades\Log;

class NabilBank extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = env('NABIL_BANK_API_URL', 'https://api.compassplus.com:11611/Exec');
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $response = $this->pay($payment);
        $payment->update(['token' => $response['OrderId'], 'session_id' => $response['SessionId']]);
        return $response['PaymentUrl'];
    }

    public function pay($payment): array
    {
        $currency        = BookingService::getCurrencyCode($this->booking, true);
        $ISOCurrencyCode = constant("App\Constants\CurrencyCodes::$currency");
        $amount          = $this->booking->deposit_amount ?: $this->booking->amount;
        $urls            = $this->getPaymentUrls($payment);
        $description     = "Payment for " . $this->booking->title;
        $merchantId      = $this->config['merchantId'];
        $xml = $this->buildXmlRequest('CreateOrder', [
            'OrderType'   => 'Purchase',
            'Merchant'    => $merchantId,
            'Amount'      => (int) ($amount * 100),
            'Currency'    => $ISOCurrencyCode,
            'Description' => $description,
            'ApproveURL'  => $urls['approve'],
            'CancelURL'   => $urls['cancel'],
            'DeclineURL'  => $urls['decline'],
            'Fee'         => 0,
        ]);
        $responseBody = $this->execute($xml);
        $this->cleanupTempFiles();
        if (is_bool($responseBody)) {
            abort(403, 'Could not initiate payment, please contact admin');
        }

        $response = $this->parseXmlResponse($responseBody);

        if ($response->Status === '00') {
            return [
                'URL'        => $response->Order->URL,
                'OrderId'    => $response->Order->OrderID,
                'SessionId'  => $response->Order->SessionID,
                'PaymentUrl' => $response->Order->URL . '?' .
                    'ORDERID=' . $response->Order->OrderID . '&' .
                    'SESSIONID=' . $response->Order->SessionID
            ];
        }

        throw new Exception('Could not initiate payment');
    }

    public function success(array $request, PaymentModel $payment): ?PaymentModel
    {
        $response    = $this->parseXmlResponse($request['xmlmsg']);
        $orderStatus = $response->OrderStatus;
        if ($orderStatus == 'APPROVED') {
            $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
            parent::incrementBookingCounter($payment);
            return $payment->refresh();
        }
        Log::error("Payment error for id: $payment->id");
        return null;
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::NABIL_BANK);
        $userCredentials = $this->getUserCredentials();

        $certFile = $this->createTempFile($userCredentials["certificateKey"], 'crt');
        $keyFile  = $this->createTempFile($userCredentials["secretKey"], 'key');

        $this->config = [
            'merchantId' => $userCredentials["merchantId"],
            'certFile'   => $certFile,
            'keyFile'    => $keyFile,
        ];
    }

    private function getOrderStatus($orderId, $sessionId): ?string
    {
        $merchantId = $this->config['merchantId'];

        $xml = $this->buildXmlRequest('GetOrderStatus', [
            'Merchant'  => $merchantId,
            'OrderID'   => $orderId,
            'SessionID' => $sessionId,
        ]);
        $data = $this->execute($xml);
        $response = $this->parseXmlResponse($data);

        return $response->Status == '00' ? $response->Order->orderStatus : null;
    }

    private function execute(string $xml): string|bool
    {
        $headers = [
            "Content-type: text/xml",
            "Content-length: " . strlen($xml),
            "Connection: close",
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSLCERT, $this->config['certFile']);
        curl_setopt($ch, CURLOPT_SSLKEY, $this->config['keyFile']);

        $data  = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($data === false) {
            Log::error("Error occurred while executing request \n Error : $error");
        }
        return $data;
    }

    private function buildXmlRequest(string $operation, array $params): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <TKKPG>
                <Request>
                    <Operation>' . $operation . '</Operation>
                    <Language>EN</Language>
                    <Order>';
        foreach ($params as $key => $value) {
            $xml .= "<$key>$value</$key>";
        }
        $xml .= '</Order>
                </Request>
            </TKKPG>';
        return $xml;
    }

    private function parseXmlResponse(string $responseBody): object
    {
        $parsedResponse = json_decode(json_encode((array) simplexml_load_string($responseBody)), false);
        return $parsedResponse->Response ?? $parsedResponse;
    }

    private function getPaymentUrls($payment): array
    {
        return [
            'approve' => secureURL(route(
                'payments.custom.success',
                [
                    'payment_code' => $payment->payment_code,
                    'payment_flag' => $payment->payment_flag
                ]
            )),
            'decline' => secureURL(route(
                'payments.custom.declined',
                ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]
            )),
            'cancel'  => secureURL(route(
                'payments.custom.cancel',
                ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]
            )),
        ];
    }

    private function createTempFile(string $content, string $extension): string
    {
        $filePath         = storage_path('app/temp/') . uniqid() . ".$extension";
        $formattedContent = $this->formatPemContent($content, $extension);
        file_put_contents($filePath, $formattedContent);

        if (DIRECTORY_SEPARATOR === '/') {
            chmod($filePath, 0777);
        }

        return $filePath;
    }

    private function formatPemContent(string $content, string $type): string
    {
        $patterns = [
            'crt' => [
                '/ /',
                '/(-----BEGIN CERTIFICATE-----|-----END CERTIFICATE-----)/',
                '/-----BEGIN\nCERTIFICATE-----\n/',
                '/-----END\nCERTIFICATE-----/'
            ],
            'key' => [
                '/ /',
                '/(-----BEGIN PRIVATE KEY-----|-----END PRIVATE KEY-----)/',
                '/([A-Za-z0-9+\/=]{64})(?=[A-Za-z0-9+\/=])/',
                '/-----BEGIN\nPRIVATE\nKEY-----\n/',
                '/-----END\nPRIVATE\nKEY-----/'
            ]
        ];

        $replacements = [
            'crt' => ["\n", "\n$1\n", "-----BEGIN CERTIFICATE-----\n", "-----END CERTIFICATE-----\n"],
            'key' => ["\n", "\n$1\n", "$1\n", "-----BEGIN PRIVATE KEY-----\n", "-----END PRIVATE KEY-----\n"]
        ];

        return preg_replace($patterns[$type], $replacements[$type], $content);
    }

    private function cleanupTempFiles(): void
    {
        unlink($this->config['certFile']);
        unlink($this->config['keyFile']);
    }
}
