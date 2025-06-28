<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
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
                                'name' => $this->booking->title,
                            ],
                            'unit_amount' => $this->booking->amount * 100,
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => urldecode(
                    secureURL(route(
                        'payments.custom.success',
                        [
                            'payment_code' => $payment->payment_code,
                            'payment_flag' => $payment->payment_flag,
                            'session_id' => '{CHECKOUT_SESSION_ID}',
                        ]
                    ))
                ),
                'cancel_url' => secureURL(route(
                    'payments.custom.cancel',
                    ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]
                )),
            ]);
            $this->booking->fill(['token' => $session->id, 'status' => PaymentStatusType::PENDING])->save();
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
        if (
            isset($response['status'])
            && $response['status'] == 'complete'
            && $payment['session_id'] === session()->getId()
        ) {
            // Fetch the PaymentIntent to get the selected payment method
            $paymentIntent = PaymentIntent::retrieve($response->payment_intent);
            $paymentMethodId = $paymentIntent?->payment_method;
            $paymentIntentId = $paymentIntent?->id;
            $paymentMethod = null;
            if ($paymentMethodId) {
                $paymentMethod = PaymentMethod::retrieve($paymentMethodId);
                $paymentMethod = $paymentMethod->type ?? null;
            }
            $isWebhooksRecommended = false;
            if (
                $paymentMethod &&
                (
                    strpos(strtolower(str_replace('-', '_', $paymentMethod)), 'multibanco') !== false ||
                    strpos(strtolower(str_replace('-', '_', $paymentMethod)), 'sofort') !== false ||
                    strpos(strtolower(str_replace('-', '_', $paymentMethod)), 'ach') !== false ||
                    strpos(strtolower(str_replace('-', '_', $paymentMethod)), 'pre_authorized') !== false ||
                    strpos(strtolower(str_replace('-', '_', $paymentMethod)), 'bank_') !== false ||
                    strpos(strtolower(str_replace('-', '_', $paymentMethod)), 'sepa') !== false
                )
            ){
                $isWebhooksRecommended = true;
            }
            $payment->fill(['status' => $isWebhooksRecommended ? PaymentStatusType::PROCESSING : PaymentStatusType::COMPLETED, 'payment_method' => $paymentMethod, 'payment_intent' => $paymentIntentId])->save();
            parent::incrementBookingCounter($payment);
            return $payment->refresh();
        }
        return null;
    }
}
