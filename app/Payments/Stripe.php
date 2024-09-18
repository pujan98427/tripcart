<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Models\Agency;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Stripe\Checkout\Session;

class Stripe extends Payment
{

    public function processPayment(): string | int
    {
        try {
            $this->setConfig();
            \Stripe\Stripe::setApiKey($this->config['secret_key']);

            $orderAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
            $payment = $this->createPayment(PaymentStatusType::STARTED);

            $currency  = BookingService::getCurrencyCode($this->booking, false);
            if (Route::current()->parameter('account')) {
                $session = Session::create([
                    'line_items' => [
                        [
                            'price_data' => [
                                'currency' => $currency,
                                'product_data' => [
                                    'name' => $this->booking->trip->name,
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
                                'paymentId' => encrypt($payment->id),
                                'session_id' => '{CHECKOUT_SESSION_ID}',
                            ]
                        )
                    ),
                    'cancel_url' => route(
                        'payments.cancel',
                        ['paymentId' => encrypt($payment->id)]
                    ),
                ]);
            } else {
                $session = Session::create([
                    'line_items' => [
                        [
                            'price_data' => [
                                'currency' => $currency,
                                'product_data' => [
                                    'name' => $this->booking->trip->name,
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
                                'paymentId' => encrypt($payment->id),
                                'session_id' => '{CHECKOUT_SESSION_ID}',
                            ]
                        )
                    ),
                    'cancel_url' => route(
                        'payments.cancel',
                        ['paymentId' => encrypt($payment->id)]
                    ),
                ]);
            }

            $this->paymentRepository->updateTokenById($payment->id, $session->id, $this->booking->user_id);
            $this->paymentRepository->updateStatus($payment, PaymentStatusType::PENDING, $this->booking->user_id);

            return $session->url;
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            abort(404, 'Payment failed');
        }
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

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        \Stripe\Stripe::setApiKey($this->config['secret_key']);

        $sessionId = $request['session_id'];
        $response = Session::retrieve($sessionId);
        if (
            isset($response['status'])
            && $response['status'] == 'complete'
            && $payment['session_id'] === session()->getId()
            && $this->verifyAmount($response->toArray())
            && $this->paymentRepository->updateStatus(
                $payment,
                PaymentStatusType::COMPLETED,
                $this->booking->user_id
            )
        ) {
            return $payment;
        }

        return null;
    }

    private function verifyAmount(array $response): bool
    {
        $bookingAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
        if ((float)$response['amount_total'] == (float)$bookingAmount * 100) {
            return true;
        }

        return false;
    }
}
