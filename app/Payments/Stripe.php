<?php

declare(strict_types = 1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use Stripe\Checkout\Session;

class Stripe extends Payment
{

    public function createPayment(): string
    {
        try {
            $this->setConfig();
            \Stripe\Stripe::setApiKey($this->config['secret_key']);

            $session = Session::create([
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'test payment',
                            ],
                            'unit_amount' => 500,
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => urldecode(
                    route(
                        'payments.success',
                        ['paymentGatewayType' => PaymentGatewayType::STRIPE, 'session_id' => '{CHECKOUT_SESSION_ID}']
                    )
                ),
                'cancel_url' => route('payments.cancel'),
            ]);

            return $session->url;
        } catch (\Exception $exception) {
            dd($exception);
        }
    }

    public function processPayment(array $request): bool
    {
        $this->setConfig();
        \Stripe\Stripe::setApiKey($this->config['secret_key']);

        $sessionId = $request['session_id'];
        $response = Session::retrieve($sessionId);

        if (isset($response['status']) && $response['status'] == 'complete') {
            return true;
        }

        return false;
    }

    /**
     * @throws UserPaymentCredentialNotFoundException
     */
    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::STRIPE);
        $userCredentials = $this->getUserCredentials();

        $this->config = [
            'publishable_key' => $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value],
            'secret_key' => $userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value],
        ];
    }

}
