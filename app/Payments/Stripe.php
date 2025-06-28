<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use Exception;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;

class Stripe extends Payment
{
    public function processPayment(): string | int
    {
        try {
            $this->setConfig();
            \Stripe\Stripe::setApiKey($this->config['secret_key']);

            $payment = $this->createPayment(PaymentStatusType::STARTED);
            $orderAmount = $this->getPaymentAmount();

            $currency  = BookingService::getCurrencyCode($this->booking, false);

            // Define all desired payment method types
            $desiredPaymentMethodTypes = [
                'card', 'ideal', 'sepa_debit', 'link', 'cashapp', 'amazon_pay', 'us_bank_account'
            ];

            // Validate enabled payment methods from Stripe account
            $enabledPaymentMethodTypes = [];
            try {
                // List enabled payment methods for the account and currency
                $paymentMethods = \Stripe\PaymentMethod::all([
                    'customer' => null, // null for account-level methods
                    'type' => 'card', // We'll check all types below
                ]);
                // Stripe does not provide a direct API to list all enabled payment method types for Checkout,
                // so we use the Account API to check capabilities
                $account = \Stripe\Account::retrieve();
                $capabilities = $account->capabilities ?? [];
                foreach ($desiredPaymentMethodTypes as $type) {
                    // For most types, Stripe enables a capability with the same name
                    // Some types may not have a direct capability, so we check for 'active' or fallback
                    if (
                        (isset($capabilities[$type]) && $capabilities[$type] === 'active') ||
                        // fallback for card, link, etc. which may not be in capabilities
                        ($type === 'card' && isset($account->charges_enabled) && $account->charges_enabled)
                    ) {
                        $enabledPaymentMethodTypes[] = $type;
                    }
                }
                // If none are enabled, fallback to 'card'
                if (empty($enabledPaymentMethodTypes)) {
                    $enabledPaymentMethodTypes = ['card','link'];
                }
            } catch (\Exception $e) {
                // If Stripe API fails, fallback to 'card'
                Log::warning('Could not validate enabled Stripe payment methods: ' . $e->getMessage());
                $enabledPaymentMethodTypes = ['card','link'];
            }

            $session = Session::create([
                'payment_method_types' => $enabledPaymentMethodTypes,
                'payment_method_options' => [
                    'card' => [
                        'request_three_d_secure' => 'automatic',
                    ],
                ],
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
            'publishable_key' => $userCredentials["publishableKey"],
            'secret_key' => $userCredentials["secretKey"],
        ];
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        \Stripe\Stripe::setApiKey($this->config['secret_key']);

        $sessionId = $request['session_id'];
        $response = Session::retrieve($sessionId);
        // Fetch the PaymentIntent to get the selected payment method
        $paymentIntent = PaymentIntent::retrieve($response->payment_intent);
        $paymentMethodId = $paymentIntent->payment_method;
        $isWebhooksRecommended = false;
        if ($paymentMethodId) {
            $paymentMethod = PaymentMethod::retrieve($paymentMethodId);
            if ($paymentMethod->type) {
                if (
                    $paymentMethod->type &&
                    (
                        strpos(strtolower(str_replace('-', '_', $paymentMethod->type)), 'multibanco') !== false ||
                        strpos(strtolower(str_replace('-', '_', $paymentMethod->type)), 'sofort') !== false ||
                        strpos(strtolower(str_replace('-', '_', $paymentMethod->type)), 'ach') !== false ||
                        strpos(strtolower(str_replace('-', '_', $paymentMethod->type)), 'pre_authorized') !== false ||
                        strpos(strtolower(str_replace('-', '_', $paymentMethod->type)), 'bank_') !== false ||
                        strpos(strtolower(str_replace('-', '_', $paymentMethod->type)), 'sepa') !== false
                    )
                ){
                    $isWebhooksRecommended = true;
                }
                $this->paymentRepository->updatePaymentMethod($payment->id, $paymentIntent->id, $paymentMethod->type);
            }
        }
        if (
            isset($response['status'])
            && $response['status'] == 'complete'
            && $payment['session_id'] === session()->getId()
            && $this->verifyAmount($response->toArray())
            && $this->paymentRepository->updateStatus(
                $payment,
                $isWebhooksRecommended ? PaymentStatusType::PROCESSING : PaymentStatusType::COMPLETED,
                $this->booking->user_id
            )
        ) {
            return $payment;
        }

        return null;
    }

    private function verifyAmount(array $response): bool
    {
        $bookingAmount = $this->getPaymentAmount();
        if (round((float)$response['amount_total'], 2) == round((float)$bookingAmount * 100, 2)) {
            return true;
        }

        return false;
    }
}
