<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
use Exception;
use Illuminate\Support\Facades\Log;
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

            $payment = $this->createPayment(PaymentStatusType::STARTED, $accessToken['access_token']);
            $response = $this->provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => secureURL(route(
                        'payments.custom.success',
                        [
                            'payment_code' => $payment->payment_code,
                            'payment_flag' => $payment->payment_flag
                        ]
                    )),
                    "cancel_url" => secureURL(route(
                        'payments.custom.cancel',
                        ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]
                    )),
                ],
                "purchase_units" => [
                    0 => [
                        "amount" => [
                            "currency_code" => $currency,
                            "value" => $this->booking->amount
                        ]
                    ]
                ]
            ]);

            if (isset($response['id']) && $response['id'] != null) {
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve') {
                        $this->booking->fill(['currency' => $currency, 'status' => PaymentStatusType::PENDING])->save();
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
            && $payment['session_id'] === session()->getId()) {
            $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
            parent::incrementBookingCounter($payment);
            return $payment->refresh();
        } else {
            Log::error("Payment error for id: $payment->id. Response json: " . json_encode($response));
        }
        return null;        
    }
}
