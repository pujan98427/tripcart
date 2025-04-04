<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class Midtrans extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = env('MIDTRANS_API_URL') ?? 'https://app.sandbox.midtrans.com/snap/v1/transactions';
        $this->setConfig();
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment);
        $amount = (int) $this->booking->amount;
        $authKey = base64_encode($this->config['server_key'] . ':');
        $transaction = [
            'transaction_details' => [
                'order_id' => 'booking-' . $this->booking->id,
                'gross_amount' => $amount,
            ]
        ];

        // Make API request
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . $authKey
        ])->post($this->url, $transaction);

        $responseData = $response->json();
        if ($responseData && $responseData['token']) {
            $initializeData = $this->getInitializeData($responseData['token'], $redirectUrls['success_url'], $redirectUrls['fail_url'], $redirectUrls['declined_url']);
            Session::put("payment_data_$payment->id", ['initializeData' => $initializeData]);
            return route('initialize-payment', ['session_id' => $payment->id]);
        } else {
            return $redirectUrls['declined_url'];
        }
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::MIDTRANS);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'merchant_id' => $userCredentials['merchant_id'],
            'client_key' => $userCredentials['client_key'],
            'server_key' => $userCredentials['server_key'],
        ];
    }

    private function getInitializeData($token, $successUrl, $failUrl, $declinedUrl)
    {
        $headerScripts = [
            [
                'src' => env('APP_DEBUG') == false ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js',
                'attributes' => 'data-client-key="' . $this->config['client_key'] . '"'
            ]
        ]; // Load Midtrans Checkout Script

        $footerScript = <<<JS
            document.addEventListener('DOMContentLoaded', function() {
                const snapToken = "{$token}";  // Correctly pass token from PHP to JS

                // Initialize Midtrans Checkout
                snap.pay(snapToken, {
                    onSuccess: function(result){
                    // success url and sending the response to the backend
                        window.location.href = "{$successUrl}?result=" + encodeURIComponent(JSON.stringify(result));
                    },
                    onPending: function(result){
                    // cancel url
                        window.location.href = "{$successUrl}?result=" + encodeURIComponent(JSON.stringify(result));
                    },
                    onError: function(result){
                    // declined url
                        window.location.href = "{$declinedUrl}";
                    },
                    onClose: function(){
                    // cancel url
                        window.location.href = "{$failUrl}";
                    }
                });
            });
        JS;

        // Add loader in the initializing page
        return [
            'title' => 'Checkout',
            'header_scripts' => $headerScripts,
            'body' => '',
            'footer_script' => $footerScript,
        ];
    }


    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $result = json_decode($request['result'], true);
        if ($result['status_code'] == '200') {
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
}
