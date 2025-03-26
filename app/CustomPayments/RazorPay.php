<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class RazorPay extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $paymentId = Session::get("booking_razor_pay_{$this->booking->payment_flag}");
        $this->setConfig();
        $payment = $this->createPayment(PaymentStatusType::STARTED);
        if (!$paymentId) {
            return route('payments.custom.declined', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]);
        }
        $this->url = env('RAZOR_PAY_API_URL', "https://api.razorpay.com/v1/payments/$paymentId");

        $response = Http::withBasicAuth($this->config['key_id'], $this->config['secret_key'])
            ->get($this->url);

        $responseData = $response->json();

        if ($response->successful()) {
            if (in_array($responseData['status'], ['authorized', 'captured'])) {
                return route('payments.custom.success', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]);
            } else {
                return route('payments.custom.declined', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]);
            }
        } else {
            return route('payments.custom.declined', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag]);
        }
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::RAZOR_PAY);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'key_id' => $userCredentials['key_id'],
            'secret_key' => $userCredentials['secret_key'],
        ];
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
        parent::incrementBookingCounter($payment);
        return $payment->refresh();
    }
}
