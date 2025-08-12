<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentGatewayException;
use App\Exceptions\PaymentException;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class Paypal extends Payment
{
    private PayPalClient $provider;

    public function processPayment(): string | int
    {
        try {
            $currency = BookingService::getCurrencyCode($this->booking, true);

            $this->setConfig();
            $this->setProvider();

            $this->provider->setApiCredentials($this->config);
            $accessToken = $this->provider->getAccessToken();

            if(isset($accessToken['access_token'])){
                $payment = $this->createPayment(PaymentStatusType::STARTED, $accessToken['access_token']);
                $orderAmount = $this->getPaymentAmount();
                if (Route::current()->parameter('account')) {
                    $response = $this->provider->createOrder([
                        "intent" => "CAPTURE",
                        "application_context" => [
                            "return_url" => route(
                                'payments.success',
                                ['paymentId' => encrypt($payment->id)]
                            ),
                            "cancel_url" => route(
                                'payments.cancel',
                                ['paymentId' => encrypt($payment->id)]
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
                } else {
                    $response = $this->provider->createOrder([
                        "intent" => "CAPTURE",
                        "application_context" => [
                            "return_url" => route(
                                'payments.success',
                                ['paymentId' => encrypt($payment->id)]
                            ),
                            "cancel_url" => route(
                                'payments.cancel',
                                ['paymentId' => encrypt($payment->id)]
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
                        if (
                            $links['rel'] == 'approve'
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
            }else{
                Log::error('Paypal Payment process error', ['accessToken' => $accessToken]);
                $title = isset($accessToken['error']['error']) ? str_replace('_', ' ', $accessToken['error']['error']) : 'Invalid Client';
                $description = isset($accessToken['error']['error_description']) ? str_replace('_', ' ', $accessToken['error']['error_description']) : 'Client Authentication failed.';
                throw new PaymentGatewayException(402, $title, $description);
            }
        } catch (Exception $exception) {
            throw new PaymentGatewayException(402, 'Paypal Payment process error', $exception->getMessage());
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
                'client_id' => $userCredentials["clientId"],
                'client_secret' => $userCredentials["secret"],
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

        if (
            isset($response['status'])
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
        $bookingAmount = $this->getPaymentAmount();

        if (!empty($amountDetail = $response['purchase_units'][0]['payments']['captures'][0])) {
            if (round((float)$amountDetail['amount']['value'], 2) == round((float)$bookingAmount, 2)) {
                return true;
            }
        }

        return false;
    }
}
