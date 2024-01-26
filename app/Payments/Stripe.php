<?php

declare(strict_types = 1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Models\Payment as PaymentModel;
use Exception;
use Stripe\Checkout\Session;

class Stripe extends Payment
{

    public function processPayment(): string
    {
        try {
            $this->setConfig();
            \Stripe\Stripe::setApiKey($this->config['secret_key']);

            $orderAmount = $this->booking->amount;

            $payment = $this->createPayment(PaymentStatusType::STARTED);

            $session = Session::create([
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'Booking for id: ' . $this->booking->id,
                            ],
                            'unit_amount' => $orderAmount * 100,
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => urldecode(
                    route(
                        'payments.success',
                        [
                            'paymentGatewayType' => PaymentGatewayType::STRIPE,
                            'payment' => $payment->id,
                            'session_id' => '{CHECKOUT_SESSION_ID}'
                        ]
                    )
                ),
                'cancel_url' => route(
                    'payments.cancel',
                    ['paymentGatewayType' => PaymentGatewayType::STRIPE, 'payment' => $payment->id]
                ),
            ]);

            $this->paymentRepository->updateTokenById($payment->id, $session->id);
            $this->paymentRepository->updateStatus($payment, PaymentStatusType::PENDING);

            return $session->url;
        } catch (Exception $exception) {
            throw new PaymentException($exception->getMessage());
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        \Stripe\Stripe::setApiKey($this->config['secret_key']);

        $sessionId = $request['session_id'];
        $response = Session::retrieve($sessionId);

        if (isset($response['status'])
            && $response['status'] == 'complete'
            && $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED)) {
            return $payment;
        }

        return null;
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
