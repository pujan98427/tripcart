<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
use Illuminate\Support\Facades\Session;

class Revolut extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = env('REVOLUT_API_URL') ?? 'https://sandbox-merchant.revolut.com/api/orders';
        $this->setConfig();
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment);
        $amount = (int) $this->booking->amount;
        $currency = BookingService::getCurrencyCode($this->booking, true);
        $unitAmount = $this->getUnitAmount($amount, $currency);

        $curl = curl_init();

        $key = "Bearer " . $this->config['secret_key'];
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode(array(
                "amount" => $unitAmount,
                "currency" => $currency,
                "merchant_order_ext_ref" => uniqid(),
                "description" => "Payment of: " . $this->booking->trip->name,
                "merchant_checkout_url" => route('initialize-payment', ['session_id' => $payment->id]),
                "merchant_cancel_url" => $redirectUrls['fail_url'],
                "merchant_return_url" => $redirectUrls['success_url'],
            )),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Accept: application/json',
                "Authorization: $key",
                'Revolut-Api-Version: 2024-09-01',
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        $responseData = json_decode($response, true);
        $initializeData = [];
        if ($responseData && $responseData['token']) {
            $initializeData = $this->getInitializeData($responseData['token'], $redirectUrls['success_url'], $redirectUrls['fail_url']);
            Session::put("payment_data_$payment->id", ['id' => $responseData['id'], 'token' => $responseData['token'], 'initializeData' => $initializeData]);
            return route('initialize-payment', ['session_id' => $payment->id, 'initializeData' => $initializeData]);
        } else {
            return $redirectUrls['declined_url'];
        }
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::REVOLUT);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'public_key' => $userCredentials['public_key'],
            'secret_key' => $userCredentials['secret_key'],
        ];
    }

    private function getInitializeData($token, $successUrl, $failUrl)
    {
        $headerScripts = [
            [
                'src' => env('APP_DEBUG') == false ? 'https://merchant.revolut.com/embed.js' : 'https://sandbox-merchant.revolut.com/embed.js',
                'attributes' => ''
            ]
        ]; // Load Revolut Checkout Script

        $footerScript = <<<JS
            document.addEventListener('DOMContentLoaded', function() {
                const orderToken = "{$token}";  // Correctly pass token from PHP to JS
                
                // Initialize Revolut Checkout
                RevolutCheckout(orderToken).then(function (instance) {
                    instance.payWithPopup({
                        email: "",  // You can customize this to pass user email dynamically if needed
                        onSuccess() {
                            // Handle successful payment
                            window.location.href = "{$successUrl}";
                        },
                        onError(error) {
                            // Handle payment error
                            window.location.href = "{$failUrl}";
                        },
                        onCancel() {
                            // Handle close button click
                            window.location.href = "{$failUrl}";
                        }
                    });
                }).catch(function(error) {
                    console.error('Error initializing Revolut Checkout:', error);
                });
            });
        JS;

        return [
            'title' => 'Checkout',
            'header_scripts' => $headerScripts,
            'body' => '',
            'footer_script' => $footerScript,
        ];
    }


    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->url = env('REVOLUT_API_URL') ?? 'https://sandbox-merchant.revolut.com/api/orders';
        $this->setConfig();
        $sessionData = Session::get("payment_data_$payment->id");
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->url . "/" . $sessionData['id'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Accept: application/json',
                'Authorization: Bearer ' . $this->config['secret_key'],
                'Revolut-Api-Version: 2024-09-01',
            ),
        ));

        $response = curl_exec($curl);
        $responseData = json_decode($response, true);
        curl_close($curl);
        if ($responseData && $responseData['state'] && in_array($responseData['state'], ['completed', 'confirmed'])) {
            $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
            parent::incrementBookingCounter($payment);
        }
        return $payment->refresh();
    }

    private function getPaymentUrls($payment): array
    {
        return [
            'success_url' => secureURL(route('payments.custom.success', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
            'fail_url' => secureURL(route('payments.custom.cancel', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
            'declined_url' => secureURL(route('payments.custom.declined', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
        ];
    }

    private function getUnitAmount($amount, $currency): int
    {
        $currencyExponents = [
            'AED' => 2,
            'AUD' => 2,
            'BGN' => 2,
            'CAD' => 2,
            'CHF' => 2,
            'CLP' => 0,
            'COP' => 2,
            'CZK' => 2,
            'DKK' => 2,
            'EUR' => 2,
            'GBP' => 2,
            'HKD' => 2,
            'HUF' => 2,
            'ILS' => 2,
            'INR' => 2,
            'ISK' => 0,
            'JPY' => 0,
            'KRW' => 0,
            'MXN' => 2,
            'NOK' => 2,
            'NZD' => 2,
            'PHP' => 2,
            'PLN' => 2,
            'QAR' => 2,
            'RON' => 2,
            'RSD' => 2,
            'SAR' => 2,
            'SEK' => 2,
            'SGD' => 2,
            'THB' => 2,
            'TRY' => 2,
            'USD' => 2,
            'ZAR' => 2,
        ];

        return $amount * pow(10, $currencyExponents[$currency]);
    }
}
