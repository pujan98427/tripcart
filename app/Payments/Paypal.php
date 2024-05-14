<?php

declare(strict_types = 1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Models\Agency;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class Paypal extends Payment
{
    private PayPalClient $provider;

    public function processPayment() : string | int
    {
        try {

            $currency = BookingService::getCurrencyCode($this->booking, true);

            if (Route::current()->parameter('account')) {
                $subdomain = Route::current()->parameter('account');
            }else{
                $url = request()->getHttpHost();
                $agency = Agency::where('custom_domain',"https://$url")->first();
                $subdomain = $agency->domain;
            }
            $this->setConfig();
            $this->setProvider();

            $this->provider->setApiCredentials($this->config);
            $accessToken = $this->provider->getAccessToken();

            $payment = $this->createPayment(PaymentStatusType::STARTED, $accessToken['access_token']);

            $orderAmount = $this->booking->amount;
            if (Route::current()->parameter('account')) {
                $response = $this->provider->createOrder([
                    "intent" => "CAPTURE",
                    "application_context" => [
                        "return_url" => route(
                            'payments.success',
                            ['account' => $subdomain, 'paymentId' => encrypt($payment->id)]
                        ),
                        "cancel_url" => route(
                            'payments.cancel',
                            ['account' => $subdomain, 'paymentId' => encrypt($payment->id)]
                        ),
                    ],
                    "purchase_units" => [
                        0 => [
                            "amount" => [
                                "currency_code" => $currency,
                                "value" => "$orderAmount"
                            ]
                        ]
                    ]
                ]);
            }else{
                $response = $this->provider->createOrder([
                    "intent" => "CAPTURE",
                    "application_context" => [
                        "return_url" => route(
                            'payments.custom.success',
                            ['account' => $subdomain, 'paymentId' => encrypt($payment->id)]
                        ),
                        "cancel_url" => route(
                            'payments.custom.cancel',
                            ['account' => $subdomain, 'paymentId' => encrypt($payment->id)]
                        ),
                    ],
                    "purchase_units" => [
                        0 => [
                            "amount" => [
                                "currency_code" => $currency,
                                "value" => "$orderAmount"
                            ]
                        ]
                    ]
                ]);
            }

            if (isset($response['id']) && $response['id'] != null) {
                // redirect to approve href
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve'
                        && $this->paymentRepository->updateStatus(
                            $payment,
                            PaymentStatusType::PENDING,
                            $this->booking->user_id
                        )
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
            abort(404);
        }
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
            'notify_url' => '',
            // Change this accordingly for your application.
            'locale' => 'en_US',
            // force gateway language  i.e. it_IT, es_ES, en_US ... (for express checkout only)
            'validate_ssl' => config('payment.mode') === 'live',
            // Validate SSL when creating api client.
        ];
    }

    private function setProvider(): void
    {
        $this->provider = new PayPalClient($this->config);
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        $this->setProvider();

        $this->provider->setApiCredentials($this->config);

        $this->provider->getAccessToken();

        $response = $this->provider->capturePaymentOrder($request['token']);

        if (isset($response['status'])
            && $response['status'] == 'COMPLETED'
            && $payment['session_id'] === session()->getId()
            && $this->verifyAmount($response)
            && $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id)
        ) {
            return $payment;
        } else {
            Log::error("Payment error for id: $payment->id. Response json: " . json_encode($response));
        }
        return null;
    }

    private function verifyAmount(array $response): bool
    {
        if (!empty($amountDetail = $response['purchase_units'][0]['payments']['captures'][0])) {
            if ((float)$amountDetail['amount']['value'] == (float)$this->booking->amount) {
                return true;
            }
        }

        return false;
    }
}
