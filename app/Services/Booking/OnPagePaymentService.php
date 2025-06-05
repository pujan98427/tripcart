<?php

namespace App\Services\Booking;

use App\Enums\PaymentStatusType;
use App\Models\{Booking, Payment, PaymentGateway};
use Illuminate\Support\Facades\{Crypt, Http, Session};

class OnPagePaymentService
{
    /*
    * Get payment gateway id based on payment type
    */
    public static function getPaymentGatewayId(string $paymentType): ?int
    {
        return PaymentGateway::where('type', $paymentType)->value('id');
    }

    /*
    * Create payment
    */
    public static function createPayment(PaymentStatusType $status, Booking $booking, string $paymentType): ?Payment
    {
        return Payment::create([
            'payment_gateway_id' => self::getPaymentGatewayId($paymentType),
            'booking_id'         => $booking->id,
            'status'             => $status,
            'token'              => null,
            'is_due_payment'     => $booking->paying_due_amount ?? false,
            'amount'             => self::calculateAmount($booking),
            'session_id'         => Session::getId(),
        ]);
    }

    /*
    * Get credentials of payment gateway
    */
    public static function getCredentials($type): array
    {
        $gateway = PaymentGateway::with(['credentialFields.agencyCredential'])
            ->whereHas('credentialFields.agencyCredential')
            ->where('type', $type)
            ->first();

        if (!$gateway) return [];

        $credentials = [];
        foreach ($gateway->credentialFields as $field) {
            $credentials[$field->field_name] = Crypt::decryptString($field->agencyCredential->value);
        }

        return $credentials;
    }

    /*
    * Get the amount being paid
    */
    public static function calculateAmount(Booking $booking): float
    {
        return $booking->paying_due_amount
            ? $booking->amount - $booking->paid_amount
            : ($booking->deposit_amount ?: $booking->amount);
    }

    /*
    * Get session key for onsite payment based on the booking of the agency
    */
    public static function getSessionKeyForOnsitePayment(int $agencyId): string
    {
        $bookingId = Booking::where('agency_id', $agencyId)->latest()->value('booking_id') ?? 1;
        return "booking_{$agencyId}_{$bookingId}";
    }

    /*
    * Convert amount to minor units
    */
    public static function convertToMinorUnits(float $amount, string $currency): int
    {
        $exponents = self::getCurrencyExponents();
        return (int) ($amount * pow(10, $exponents[$currency] ?? 2));
    }

    /*
    * Get currency exponents based on currency
    */
    private static function getCurrencyExponents(): array
    {
        return require base_path('config/currency_exponents.php');
    }

    /*
    * Get Payload for Initiating Payment
    */
    public static function getInitiatingPaymentPayload(string $currency, $trip, Booking $booking, Payment $payment, string $paymentGatewayType): ?string
    {
        // update the methods for different payment gateways
        switch ($paymentGatewayType) {
            case 'razor_pay':
                return self::buildRazorpayPayload($currency, $trip, $booking, $payment);
            default:
                return null;
        }
    }

    /*
    * Razor pay methods
    */
    public static function buildRazorpayPayload(string $currency, $trip, Booking $booking, Payment $payment): ?string
    {
        $paymentGatewayType = optional($payment->paymentGateway)->type;
        if (!$paymentGatewayType) return null;

        $credentials = self::getCredentials($paymentGatewayType);
        if (empty($credentials)) return null;

        $amount      = self::calculateAmount($booking);
        $unitAmount  = self::convertToMinorUnits($amount, $currency);
        $orderId     = self::createRazorpayOrder($credentials, $unitAmount, $currency);

        if (!$orderId) return null;

        $agencyLogo  = getAgencyLogo() ?? '';
        $tripName    = $trip->name;
        $keyId       = $credentials['key_id'];

        return <<<JS
            function initiateRazorPay() {
                const options = {
                    key: "$keyId",
                    amount: "$unitAmount",
                    currency: "$currency",
                    name: "$tripName",
                    description: "Booking for $tripName",
                    image: "$agencyLogo",
                    order_id: "$orderId",
                    handler: function (response) {
                        const form = document.getElementById('onsite-checkout-form');
                        if (!form) return console.error('Payment form not found');
                        document.querySelector('.loader')?.style.setProperty('display', 'flex');

                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'razorpay_payment_id';
                        input.value = response.razorpay_payment_id;
                        form.appendChild(input);

                        if (response.razorpay_payment_id) form.submit();
                    },
                    modal: {
                        ondismiss: function () {
                            const form = document.getElementById('onsite-checkout-form');
                            if (form) form.submit();
                        }
                    },
                    theme: { color: "#3399cc" },
                    notes: { address: "Additional Information" },
                    prefill: { name: "", email: "", contact: "" },
                };

                const rzp = new Razorpay(options);
                rzp.on('payment.failed', function (response) {
                    const form = document.getElementById('onsite-checkout-form');
                    if (form) form.submit();
                });
                rzp.open();
            }
            initiateRazorPay();
        JS;
    }

    /*
    * Create Razorpay order
    */
    public static function createRazorpayOrder(array $credentials, int $amount, string $currency): ?string
    {
        $url = env('RAZOR_PAY_API_URL', 'https://api.razorpay.com/v1/orders');

        try {
            $response = Http::withBasicAuth($credentials['key_id'], $credentials['secret_key'])
                ->post($url, [
                    'amount'   => $amount,
                    'currency' => $currency,
                    'receipt'  => 'order_rcptid_11',
                ]);

            $data = $response->json();

            return ($response->successful() && $data['status'] === 'created') ? $data['id'] : null;
        } catch (\Exception $e) {
            report($e);
            return null;
        }
    }
}
