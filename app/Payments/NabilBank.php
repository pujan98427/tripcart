<?php

declare(strict_types=1);

namespace App\Payments;


use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use Exception;

class NabilBank extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = "https://api.compassplus.com:11611/Exec";
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $response = $this->pay($payment->id);

        return $response['PaymentUrl'];
    }

    public function pay($orderId): array
    {
        $amount      = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        $approveUrl  = route('payments.nabil.success', ['orderId' => encrypt($orderId)]);
        $declineUrl  = route('payments.nabil.declined', ['orderId' => encrypt($orderId)]);
        $cancelUrl   = route('payments.nabil.cancel', ['orderId' => encrypt($orderId)]);
        $description = "Payment for ".$this->booking->trip->name;
        $merchantId  = $this->config['merchantId'];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <TKKPG>
                <Request>
                    <Operation>CreateOrder</Operation>
                    <Language>EN</Language>
                    <Order>
                        <OrderType>Purchase</OrderType>
                        <Merchant>'.$merchantId.'</Merchant>
                        <Amount>'.(int) ($amount * 100).'</Amount>
                        <Currency>524</Currency>
                        <Description>'.$description.'</Description>
                        <ApproveURL>'.$approveUrl.'</ApproveURL>
                        <CancelURL>'.$cancelUrl.'</CancelURL>
                        <DeclineURL>'.$declineUrl.'</DeclineURL>
                        <Fee>0</Fee>
                    </Order>
                </Request>
            </TKKPG>';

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

        $responseBody = curl_exec($ch);
        curl_close($ch);
        unlink($this->config['certFile']);
        unlink($this->config['keyFile']);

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
        $data     = null;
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

//test
// Key for encryption and decryption
        $keyValue = '0123456789abcdef';

// Sample data to encrypt
        $orderId = '1234567890';
        $sessionId = 'abcdefghij';

        // Encrypting Order ID and Session ID
        $encryptedOrderId = $this->encryptData($orderId, $keyValue);
        $encryptedSessionId = $this->encryptData($sessionId, $keyValue);

        dump("Encrypted Order ID: $encryptedOrderId");
        dump("Encrypted Session ID: $encryptedSessionId");

        // Decrypting Order ID and Session ID
        $opensslDecryptOrderId = $this->decryptData($encryptedOrderId, $keyValue);
        $opensslDecryptSessionId = $this->decryptData($encryptedSessionId, $keyValue);

        dump("Decrypted Order ID: $opensslDecryptOrderId");
        dump("Decrypted Session ID: $opensslDecryptSessionId");
//test end

        if (!$responseBody) {
            throw new Exception('Could not initiate payment');
        } else {
            return $data;
        }
    }

    // Encryption function
    function encryptData($data, $key) {
        $cipherMethod = 'des-ecb';
        $encryptedData = openssl_encrypt($data, $cipherMethod, hex2bin($key), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        dd($encryptedData);
        return bin2hex($encryptedData); // Convert binary data to hexadecimal
    }

// Decryption function
    function decryptData($encryptedHex, $key) {
        $cipherMethod = 'des-ecb';
        $decryptedData = openssl_decrypt(hex2bin($encryptedHex), $cipherMethod, hex2bin($key), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        return $decryptedData;
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        $orderId = $request['paymentId'];
        $payment = $this->paymentRepository->getPaymentById(decrypt($orderId));
        $this->setProvider();
        $this->provider->setApiCredentials($this->config);
        $this->provider->getAccessToken();
        $response = $this->provider->capturePaymentOrder($request['token']);

        if (
            isset($response['status'])
            && $response['status'] == 'COMPLETED'
            && $payment['session_id'] === session()->getId()
            && $this->verifyAmount($response)
            && $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id)
        ) {
            return $payment;
        } else {
            Log::error("Payment error for id: $payment->id. Response json: ".json_encode($response));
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

    private function verifyAmount(array $response): bool
    {
        $bookingAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        if ((float) $response['amount_total'] == (float) $bookingAmount * 100) {
            return true;
        }

        return false;
    }
}

