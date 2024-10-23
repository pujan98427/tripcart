<?php

declare(strict_types=1);

namespace App\Payments;


use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use Exception;

class NabilBank extends Payment
{
    protected string $url;
    protected string $certFile;
    protected string $keyFile;

    public function processPayment(): string
    {
        $this->url = "https://api.compassplus.com:11611/Exec";
//        $this->certFile = base_path('payment/test/tripcart.com.crt');
//        $this->keyFile = base_path('payment/test/tripcart.com.key');
        $this->setConfig();
        $this->pay();
        $payment = $this->createPayment(PaymentStatusType::STARTED);

    }

    public function pay(): string
    {
        $amount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        $orderId = $this->booking->id;
        $approveUrl = "";
        $declineUrl = "";
        $cancelUrl = "";

        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <TKKPG>
                <Request>
                    <Operation>CreateOrder</Operation>
                    <Language>EN</Language>
                    <Order>
                        <OrderType>Purchase</OrderType>
                        <Merchant>NABIL106757</Merchant>
                        <Amount>' . (int) ($amount * 100) . '</Amount>
                        <Currency>524</Currency>
                        <Description>' . $orderId . '</Description>
                        <ApproveURL>' . $approveUrl . '</ApproveURL>
                        <CancelURL>' . $cancelUrl . '</CancelURL>
                        <DeclineURL>' . $declineUrl . '</DeclineURL>
                        <Fee>0</Fee>
                    </Order>
                </Request>
            </TKKPG>';

        $headers = array(
            "Content-type: text/xml",
            "Content-length: " . strlen($xml),
            "Connection: close",
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSLCERT, $this->certFile);
        curl_setopt($ch, CURLOPT_SSLKEY, $this->keyFile);

        $data = curl_exec($ch);
        curl_close($ch);
        // Clean up: Remove the temporary files
        unlink($this->certFile);
        unlink($this->keyFile);

        if (!$data) {
            throw new Exception('Failed to connect to payment gateway');
        } else {
            return htmlentities($data);
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        // TODO: Implement success() method.
    }


    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::NABIL_BANK);
        $userCredentials = $this->getUserCredentials();
//        $this->config = [
//            'certificate_key' => $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value],
//            'secret_key' => $userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value],
//        ];
        $cert = $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value];
        $privateKey = $userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value];

        // Create temporary files for the cert and key
        $certFile = tempnam(sys_get_temp_dir(), 'cert_').".crt";
        $keyFile = tempnam(sys_get_temp_dir(), 'key_').".key";

//        $certFile = storage_path('app/temp/cert_') . uniqid() . ".crt";
//        $keyFile = storage_path('app/temp/key_') . uniqid() . ".key";

        // Reformat the certificate to ensure proper PEM format
        $sslCertFormatted = str_replace(" ", "\n", $cert);
        $sslCertFormatted = preg_replace('/(-----BEGIN CERTIFICATE-----|-----END CERTIFICATE-----)/', "\n$1\n", $sslCertFormatted);

        // Further ensure 64-character lines within the certificate body
        $sslCertFormatted = preg_replace('/([A-Za-z0-9+\/=]{64})(?=[A-Za-z0-9+\/=])/', "$1\n", $sslCertFormatted);

        // Remove excessive spaces and ensure proper line breaks
        $sslCertFormatted = str_replace(" ", "\n", $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value]);

        // Make sure the BEGIN and END markers are properly formatted with no extra newlines
        $sslCertFormatted = str_replace(
            ["-----BEGIN\nCERTIFICATE-----\n", "-----END\nCERTIFICATE-----"],
            ["-----BEGIN CERTIFICATE-----\n", "-----END CERTIFICATE-----"],
            $sslCertFormatted
        );

        // Reformat the private key to ensure proper PEM format
        $sslKeyFormatted = str_replace(" ", "\n", $privateKey);
        $sslKeyFormatted = preg_replace('/(-----BEGIN PRIVATE KEY-----|-----END PRIVATE KEY-----)/', "\n$1\n", $sslKeyFormatted);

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

        $this->certFile = $certFile;
        $this->keyFile = $keyFile;
    }
}

