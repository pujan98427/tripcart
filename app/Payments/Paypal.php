<?php

declare(strict_types = 1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Models\Payment as PaymentModel;
use Exception;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class Paypal extends Payment
{
    private PayPalClient $provider;

    public function processPayment(): string
    {
        try {
            $this->setConfig();
            $this->setProvider();

            $this->provider->setApiCredentials($this->config);
            $accessToken = $this->provider->getAccessToken();

            $payment = $this->createPayment(PaymentStatusType::STARTED, $accessToken['access_token']);

            $orderAmount = $this->booking->amount;

            $response = $this->provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => route(
                        'payments.success',
                        ['paymentGatewayType' => PaymentGatewayType::PAYPAL, 'payment' => $payment->id]
                    ),
                    "cancel_url" => route(
                        'payments.cancel',
                        ['paymentGatewayType' => PaymentGatewayType::PAYPAL, 'payment' => $payment->id]
                    ),
                ],
                "purchase_units" => [
                    0 => [
                        "amount" => [
                            "currency_code" => "USD",
                            "value" => "$orderAmount"
                        ]
                    ]
                ]
            ]);

            if (isset($response['id']) && $response['id'] != null) {
                // redirect to approve href
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve'
                        && $this->paymentRepository->updateStatus($payment, PaymentStatusType::PENDING)
                    ) {
                        return $links['href'];
                    }
                }
            }

            if (isset($response['error'])) {
                throw new PaymentException($response['error']['message']);
            }

            throw new PaymentException('Paypal Payment process error');
        } catch (Exception $exception) {
            throw new PaymentException($exception->getMessage());
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        $this->setProvider();

        $this->provider->setApiCredentials($this->config);

        $accessToken = $this->provider->getAccessToken();

        $response = $this->provider->capturePaymentOrder($request['token']);

        if (isset($response['status'])
            && $response['status'] == 'COMPLETED'
            && $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED)
        ) {
            return $payment;
        } else {
            Log::error("Payment error for id: $payment->id.");
        }

        return null;
    }

    public function setConfig(): void
    {
        $paymentMode = config('payment.mode') !== 'live' ? 'sandbox' : 'live';
        $this->setPaymentGatewayType(PaymentGatewayType::PAYPAL);
        $userCredentials = $this->getUserCredentials();

        $this->config = [
            'mode' => $paymentMode,
            // Can only be 'sandbox' Or 'live'. If empty or invalid, 'live' will be used.
            $paymentMode => [
                'client_id' => $userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value],
                'client_secret' => $userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value],
            ],

            'payment_action' => 'Sale',
            // Can only be 'Sale', 'Authorization' or 'Order'
            'currency' => 'USD',
            'notify_url' => env('PAYPAL_NOTIFY_URL', ''),
            // Change this accordingly for your application.
            'locale' => env('PAYPAL_LOCALE', 'en_US'),
            // force gateway language  i.e. it_IT, es_ES, en_US ... (for express checkout only)
            'validate_ssl' => config('payment.mode') === 'live',
            // Validate SSL when creating api client.
        ];
    }

    private function setProvider(): void
    {
        $this->provider = new PayPalClient($this->config);
    }
}
