<?php

declare(strict_types=1);

namespace App\Payments;


use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use Exception;
use Illuminate\Support\Facades\Log;

class NabilBank extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = "https://api.compassplus.com:11611/Exec";
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $response = $this->pay($payment->id);
        $payment->update(['token' => $response['OrderId'], 'session_id' => $response['SessionId']]);

        return $response['PaymentUrl'];
    }

    public function pay($orderId): array
    {
        $currency        = BookingService::getCurrencyCode($this->booking, true);
        $ISOCurrencyCode = constant("App\Constants\CurrencyCodes::$currency");
        $amount          = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        $approveUrl      = secureURL(route('payments.success', ['paymentId' => encrypt($orderId)]));
        $declineUrl      = secureURL(route('payments.declined', ['paymentId' => encrypt($orderId)]));
        $cancelUrl       = secureURL(route('payments.cancel', ['paymentId' => encrypt($orderId)]));
        $description     = "Payment for ".$this->booking->trip->name;
        $merchantId      = $this->config['merchantId'];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <TKKPG>
                <Request>
                    <Operation>CreateOrder</Operation>
                    <Language>EN</Language>
                    <Order>
                        <OrderType>Purchase</OrderType>
                        <Merchant>'.$merchantId.'</Merchant>
                        <Amount>'.(int) ($amount * 100).'</Amount>
                        <Currency>'.$ISOCurrencyCode.'</Currency>
                        <Description>'.$description.'</Description>
                        <ApproveURL>'.$approveUrl.'</ApproveURL>
                        <CancelURL>'.$cancelUrl.'</CancelURL>
                        <DeclineURL>'.$declineUrl.'</DeclineURL>
                        <Fee>0</Fee>
                    </Order>
                </Request>
            </TKKPG>';

        // Log the request payload
        Log::channel('nabil_logs')->info('Creating Order', ['payload' => $xml]);

        $responseBody = $this->execute($xml);
        //Log the response
        Log::channel('nabil_logs')->info('Order status response for order Id '.$orderId, ['response' => $responseBody]);

        unlink($this->config['certFile']);
        unlink($this->config['keyFile']);

        if (is_bool($responseBody)) {
            abort(403, 'Could not initiate payment, please contact admin');
        }

        $data =
            json_decode(
                json_encode(
                    (array) simplexml_load_string($responseBody)
                ),
                false
            );

        $response = $data->Response;
        $order    = $response->Order;
        $status   = $response->Status;
        if ($status === '00') {
            $data = [
                'URL'        => $order->URL,
                'OrderId'    => $order->OrderID,
                'SessionId'  => $order->SessionID,
                'PaymentUrl' => $order->URL.'?'.
                    'ORDERID='.$order->OrderID.'&'.
                    'SESSIONID='.$order->SessionID
            ];
        }

        if (!$responseBody) {
            throw new Exception('Could not initiate payment');
        } else {
            return $data;
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $response    = json_decode(
            json_encode(
                (array) simplexml_load_string($request['xmlmsg'])
            ),
            false
        );
        $orderId     = $response->OrderID;
        $sessionId   = $response->SessionId;
        $orderStatus = $response->OrderStatus;
        if (
            $orderStatus == 'APPROVED'
//            && $payment->token === $orderId
//            && $payment->session_id === $sessionId
            && $this->verifyAmount($response->PurchaseAmount)
            && $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id)
        ) {
            //Log the response
            Log::channel('nabil_logs')->info('Payment Success Response for '.$orderId, ['response' => $request]);

            return $payment;
        } else {
            Log::error("Payment error for id: $payment->id");
        }
        return null;
    }


    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::NABIL_BANK);
        $userCredentials = $this->getUserCredentials();

        $cert       = $userCredentials["certificateKey"];
        $privateKey = $userCredentials["secretKey"];
        $merchantId = $userCredentials["merchantId"];

        // Create temporary files for the cert and key
        $certFile = tempnam(sys_get_temp_dir(), 'cert_').".crt";
        $keyFile  = tempnam(sys_get_temp_dir(), 'key_').".key";

//        $certFile = storage_path('app/temp/cert_') . uniqid() . ".crt";
//        $keyFile = storage_path('app/temp/key_') . uniqid() . ".key";

        // Reformat the certificate to ensure proper PEM format
        $sslCertFormatted = str_replace(" ", "\n", $cert);
        $sslCertFormatted = preg_replace('/(-----BEGIN CERTIFICATE-----|-----END CERTIFICATE-----)/', "\n$1\n",
            $sslCertFormatted);


        // Remove excessive spaces and ensure proper line breaks
        $sslCertFormatted = str_replace(" ", "\n", $sslCertFormatted);

        // Make sure the BEGIN and END markers are properly formatted with no extra newlines
        $sslCertFormatted = str_replace(
            ["-----BEGIN\nCERTIFICATE-----\n", "-----END\nCERTIFICATE-----"],
            ["-----BEGIN CERTIFICATE-----\n", "-----END CERTIFICATE-----"],
            $sslCertFormatted
        );

        // Reformat the private key to ensure proper PEM format
        $sslKeyFormatted = str_replace(" ", "\n", $privateKey);
        $sslKeyFormatted = preg_replace('/(-----BEGIN PRIVATE KEY-----|-----END PRIVATE KEY-----)/', "\n$1\n",
            $sslKeyFormatted);

        // Further ensure 64-character lines within the private key body
        $sslKeyFormatted = preg_replace('/([A-Za-z0-9+\/=]{64})(?=[A-Za-z0-9+\/=])/', "$1\n", $sslKeyFormatted);

        // Remove excessive spaces and ensure proper line breaks
        $sslKeyFormatted = str_replace(" ", "\n", $sslKeyFormatted);

        // Make sure the BEGIN and END markers are properly formatted with no extra newlines
        $sslKeyFormatted = str_replace(
            ["-----BEGIN\nPRIVATE\nKEY-----\n", "-----END\nPRIVATE\nKEY-----"],
            ["-----BEGIN PRIVATE KEY-----\n", "-----END PRIVATE KEY-----"],
            $sslKeyFormatted
        );

        file_put_contents($certFile, $sslCertFormatted);
        file_put_contents($keyFile, $sslKeyFormatted);

        $this->config = [
            'merchantId' => $merchantId,
            'certFile'   => $certFile,
            'keyFile'    => $keyFile,
        ];
    }

    private function getOrderStatus($orderId, $sessionId): ?string
    {
        $merchantId = $this->config['merchantId'];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <TKKPG>
             <Request>
             <Operation>GetOrderStatus</Operation>
             <Language>EN</Language>
             <Order>
             <Merchant>'.$merchantId.'</Merchant>
             <OrderID>'.$orderId.'</OrderID>
             </Order>
             <SessionID>'.$sessionId.'</SessionID>
             </Request>
            </TKKPG>';

        // Log the request payload
        Log::channel('nabil_logs')->info('Fetching order status for order Id '.$orderId, ['payload' => $xml]);

        $data = $this->execute($xml);
//        Log the response
        Log::channel('nabil_logs')->info('Order status response for order Id '.$orderId, ['response' => $data]);
        $data = json_decode(
            json_encode(
                (array) simplexml_load_string($data)
            ),
            false
        );
        if ($data->Response->Status == '00') {
            return $data->Response->Order->orderStatus;
        }
        return null;
    }

    private function verifyAmount($purchaseAmount): bool
    {
        $bookingAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        if ((float) $purchaseAmount == (float) $bookingAmount * 100) {
            return true;
        }

        return false;
    }

    /**
     * @param  string  $xml
     * @return bool|string
     */
    private function execute(string $xml): string|bool
    {
        $headers = array(
            "Content-type: text/xml",
            "Content-length: ".strlen($xml),
            "Connection: close",
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSLCERT, $this->config['certFile']);
        curl_setopt($ch, CURLOPT_SSLKEY, $this->config['keyFile']);

        $data = curl_exec($ch);
        curl_close($ch);

        return $data;
    }
}

