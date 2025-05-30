<?php

namespace App\Services\Booking;

use App\Enums\PaymentStatusType;
use App\Models\Booking;
use App\Models\PaymentGateway;
use App\Models\Payment;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

class OnPagePaymentService
{
    public static function getPaymentgatewayId($paymentType)
    {
        return PaymentGateway::where('type', $paymentType)->first()->id;
    }

    public static function createPayment(PaymentStatusType $status, $booking, $paymentType): Payment|null
    {
        $payment = Payment::create([
            'payment_gateway_id' => self::getPaymentgatewayId($paymentType),
            'booking_id'         => $booking->id,
            'status'             => $status,
            'token'              => null,
            'is_due_payment'     => $booking->paying_due_amount ?? false,
            'amount'             => self::getPaymentAmount($booking),
            'session_id'         => session()->getId()
        ]);

        return $payment;
    }

    public static function getPayloadForRazorPay($currencySymbol, $trip, $booking, $payment, $sessionKey)
    {
        $paymentGatewayType = data_get($payment, 'paymentGateway.type');
        if(!$paymentGatewayType){
            return null;
        }
        $credentials = self::getUserCredentials($paymentGatewayType);
        $amount = self::getPaymentAmount($booking);
        $unitAmount = self::getUnitAmount($amount, $currencySymbol);
        $orderId = self::getRazorPayOrderId($credentials, $unitAmount, $currencySymbol);
        $agencyLogo = getAgencyLogo() ?? '';
        if(!$orderId){
            return null;
        }
        if(count($credentials) < 1){
            return null;
        }
        $script = <<<JS
            function initiateRazorPay(){
                const razorPayOptions = {
                    "key": "{$credentials['key_id']}",
                    "amount": "{$unitAmount}",
                    "currency": "{$currencySymbol}",
                    "name": "{$trip->name}",
                    "description": "Booking for {$trip->name}",
                    "image": "{$agencyLogo}",
                    "order_id": "{$orderId}",
                    "handler": function (response){
                        // Get the active form
                        const checkoutLoader = document.querySelector('.loader');
                        checkoutLoader.style.display = 'flex';
                        const onSiteForm = document.getElementById('onsite-checkout-form');
                        if (!onSiteForm) {
                            console.error('Payment form not found');
                            return;
                        }

                        // Add payment ID to form
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'razorpay_payment_id';
                        hiddenInput.value = response.razorpay_payment_id;
                        onSiteForm.appendChild(hiddenInput);
                        if(response && response.razorpay_payment_id){
                            onSiteForm.submit();
                        }
                    },
                    "modal": {
                        "ondismiss": function(){
                            const onSiteForm = document.getElementById('onsite-checkout-form');
                            if (!onSiteForm) {
                                return;
                            }
                            onSiteForm.submit();
                        }
                    },
                    "prefill": {
                        "name": "",
                        "email": "",
                        "contact": ""
                    },
                    "notes": {
                        "address": "Additional Information"
                    },
                    "theme": {
                        "color": "#3399cc"
                    }
                };

                const rzp1 = new Razorpay(razorPayOptions);
                
                rzp1.on('payment.failed', function (response) {
                    console.error("Payment failed:", response.error);
                    alert("Payment failed: " + (response.error.description || "Please try again"));
                });

                rzp1.open();
            }
            initiateRazorPay();
        JS;
        return $script;
    }

    public static function getPaymentAmount($booking)
    {
        if ($booking->paying_due_amount === true) {
            return $booking->amount - $booking->paid_amount;
        }
        return $booking->deposit_amount ? $booking->deposit_amount : $booking->amount;
    }

    public static function getSessionKeyForOnsitePayment($agencyId)
    {
        $latestBooking = Booking::where('agency_id', $agencyId)->latest()->first();
        $bookingId = $latestBooking ? $latestBooking->booking_id : 1;
        return "booking_razor_pay_{$agencyId}_{$bookingId}";
    }

    public static function getUnitAmount($amount, $currency)
    {
        $currencyExponents = [
            "AED" => 2,
            "ALL" => 2,
            "AMD" => 2,
            "ARS" => 2,
            "AUD" => 2,
            "AWG" => 2,
            "AZN" => 2,
            "BAM" => 2,
            "BBD" => 2,
            "BDT" => 2,
            "BGN" => 2,
            "BHD" => 3,
            "BIF" => 0,
            "BMD" => 2,
            "BND" => 2,
            "BOB" => 2,
            "BRL" => 2,
            "BSD" => 2,
            "BTN" => 2,
            "BWP" => 2,
            "BZD" => 2,
            "CAD" => 2,
            "CHF" => 2,
            "CLP" => 0,
            "CNY" => 2,
            "COP" => 2,
            "CRC" => 2,
            "CUP" => 2,
            "CVE" => 2,
            "CZK" => 2,
            "DJF" => 0,
            "DKK" => 2,
            "DOP" => 2,
            "DZD" => 2,
            "EGP" => 2,
            "ETB" => 2,
            "EUR" => 2,
            "FJD" => 2,
            "GBP" => 2,
            "GHS" => 2,
            "GIP" => 2,
            "GMD" => 2,
            "GNF" => 0,
            "GTQ" => 2,
            "GYD" => 2,
            "HKD" => 2,
            "HNL" => 2,
            "HRK" => 2,
            "HTG" => 2,
            "HUF" => 2,
            "IDR" => 2,
            "ILS" => 2,
            "INR" => 2,
            "IQD" => 3,
            "ISK" => 0,
            "JMD" => 2,
            "JOD" => 3,
            "JPY" => 0,
            "KES" => 2,
            "KGS" => 2,
            "KHR" => 2,
            "KMF" => 0,
            "KRW" => 0,
            "KWD" => 3,
            "KYD" => 2,
            "KZT" => 2,
            "LAK" => 2,
            "LKR" => 2,
            "LRD" => 2,
            "LSL" => 2,
            "MAD" => 2,
            "MDL" => 2,
            "MGA" => 2,
            "MKD" => 2,
            "MMK" => 2,
            "MNT" => 2,
            "MOP" => 2,
            "MUR" => 2,
            "MVR" => 2,
            "MWK" => 2,
            "MXN" => 2,
            "MYR" => 2,
            "MZN" => 2,
            "NAD" => 2,
            "NGN" => 2,
            "NIO" => 2,
            "NOK" => 2,
            "NPR" => 2,
            "NZD" => 2,
            "OMR" => 3,
            "PEN" => 2,
            "PGK" => 2,
            "PHP" => 2,
            "PKR" => 2,
            "PLN" => 2,
            "PYG" => 0,
            "QAR" => 2,
            "RON" => 2,
            "RSD" => 2,
            "RUB" => 2,
            "RWF" => 0,
            "SAR" => 2,
            "SCR" => 2,
            "SEK" => 2,
            "SGD" => 2,
            "SLL" => 2,
            "SOS" => 2,
            "SSP" => 2,
            "SVC" => 2,
            "SZL" => 2,
            "THB" => 2,
            "TND" => 3,
            "TRY" => 2,
            "TTD" => 2,
            "TWD" => 2,
            "TZS" => 2,
            "UAH" => 2,
            "UGX" => 0,
            "USD" => 2,
            "UYU" => 2,
            "UZS" => 2,
            "VND" => 0,
            "VUV" => 0,
            "XAF" => 0,
            "XCD" => 2,
            "XOF" => 0,
            "XPF" => 0,
            "YER" => 2,
            "ZAR" => 2,
            "ZMW" => 2
        ];

        return $amount * pow(10, $currencyExponents[$currency]);
    }

    public static function getUserCredentials($paymentGatewayType): array
    {
        $paymentGateway = PaymentGateway::with(["credentialFields.agencyCredential"])->whereHas('credentialFields.agencyCredential')->where('type', $paymentGatewayType)->first();
        if ($paymentGateway) {
            $credentials = [];
            foreach ($paymentGateway->credentialFields as $credentialField) {
                $credentials[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
            }
            return $credentials;
        }
        return [];
    }

    public static function getRazorPayOrderId($credentials, $unitAmount, $currency)
    {
        $url = env('RAZOR_PAY_API_URL', "https://api.razorpay.com/v1/orders");
        try{
            $response = Http::withBasicAuth($credentials['key_id'], $credentials['secret_key'])
                ->post($url, [
                    'amount' => $unitAmount,
                    'currency' => $currency,
                    'receipt' => 'order_rcptid_11'
                ]);
            $responseData = $response->json();
            if($response->successful() && isset($responseData['id']) && isset($responseData['status']) && $responseData['status'] == 'created'){
                return $responseData['id'];
            }
            return null;
        }catch(\Exception $e){
            return null;
        }
    }
}

