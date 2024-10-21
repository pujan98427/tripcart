<?php

declare(strict_types=1);

namespace App\Payments;


use Exception;

class NabilPaymentService
{
    protected string $url;
    protected string $certFile;
    protected string $keyFile;

    public function __construct()
    {
        $this->url = "https://api.compassplus.com:11611/Exec";
        $this->certFile = base_path('payment/test/tripcart.com.crt');
        $this->keyFile = base_path('payment/test/tripcart.com.key');
    }

    public function pay(int $orderId, $amount, $approveUrl, $cancelUrl, $declineUrl): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
            <TKKPG>
                <Request>
                    <Operation>CreateOrder</Operation>
                    <Language>EN</Language>
                    <Order>
                        <OrderType>Purchase</OrderType>
                        <Merchant>NABIL106757</Merchant>
                        <Amount>' . $amount . '</Amount>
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
        curl_setopt($ch, CURLOPT_URL,$this->url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSLCERT, $this->certFile);
        curl_setopt($ch, CURLOPT_SSLKEY, $this->keyFile);

        $data = curl_exec($ch);
        curl_close($ch);

        if (!$data) {
            throw new Exception('Failed to connect to payment gateway');
        } else {
            return htmlentities($data);
        }
    }
}

