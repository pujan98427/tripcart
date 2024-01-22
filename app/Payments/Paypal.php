<?php

declare(strict_types = 1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class Paypal extends Payment
{
    private PayPalClient $provider;

    public function createPayment(): string
    {
        try {
            $this->setConfig();
            $this->setProvider();

            $this->provider->setApiCredentials($this->config);

            $paypalToken = $this->provider->getAccessToken();

            $response = $this->provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => route('payments.success', ['paymentGatewayType' => PaymentGatewayType::PAYPAL]),
                    "cancel_url" => route('payments.cancel'),
                ],
                "purchase_units" => [
                    0 => [
                        "amount" => [
                            "currency_code" => "USD",
                            "value" => "5.00"
                        ]
                    ]
                ]
            ]);

            if (isset($response['id']) && $response['id'] != null) {
                // redirect to approve href
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve') {
                        return $links['href'];
                    }
                }
            }

            throw new \Exception('Payment process error');
        } catch (\Exception $exception) {
            dd($exception);
        }
    }

    public function processPayment(array $request): bool
    {
        $this->setConfig();
        $this->setProvider();

        $this->provider->setApiCredentials($this->config);
        $this->provider->getAccessToken();

        $response = $this->provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            return true;
        }

        return false;
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::PAYPAL);
        $userCredentials = $this->getUserCredentials();

        $this->config = [
            'mode' => 'sandbox',
            // Can only be 'sandbox' Or 'live'. If empty or invalid, 'live' will be used.
            'sandbox' => [
                'client_id' => $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value],
                'client_secret' => $userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value],
//                'app_id' => 'APP-80W284485P519543T',
            ],

            'payment_action' => 'Sale',
            // Can only be 'Sale', 'Authorization' or 'Order'
            'currency' => 'USD',
            'notify_url' => env('PAYPAL_NOTIFY_URL', ''),
            // Change this accordingly for your application.
            'locale' => env('PAYPAL_LOCALE', 'en_US'),
            // force gateway language  i.e. it_IT, es_ES, en_US ... (for express checkout only)
            'validate_ssl' => env('PAYPAL_VALIDATE_SSL', false),
            // Validate SSL when creating api client.
        ];
    }

    private function setProvider(): void
    {
        $this->provider = new PayPalClient($this->config);
    }
}
