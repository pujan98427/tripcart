<?php

namespace Payments;

class CybersourcePay
{
    private $booking;
    private $apiEndpoint;
    private $apiKey;

    public function __construct($booking)
    {
        $this->booking = $booking;
        $this->apiEndpoint = 'https://api.cybersource.com'; // Example endpoint
        $this->apiKey = 'your_api_key_here'; // Replace with actual API key
    }

    public function processPayment($orderAmount, $currency)
    {
        $paymentData = [
            'paymentInformation' => [
                'card' => [
                    'number' => $this->booking->card_number,
                    'securityCode' => $this->booking->cvv,
                    'expirationMonth' => $this->booking->expiration_month,
                    'expirationYear' => $this->booking->expiration_year,
                ],
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => $orderAmount,
                    'currency' => $currency,
                ],
                'lineItems' => [
                    [
                        'productIdentifier' => $this->booking->trip->name,
                        'quantity' => 1,
                        'unitPrice' => $orderAmount,
                    ],
                ],
            ],
        ];

        $response = $this->sendRequest($paymentData);

        return $response;
    }

    private function sendRequest($data)
    {
        $ch = curl_init($this->apiEndpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }
}
