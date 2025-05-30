<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class RazorPay extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $paymentId = Session::get("razor_pay_{$this->booking->id}");
        $this->setConfig();
        $payment = PaymentModel::where('booking_id', $this->booking->id)->first();
        Session::forget("razor_pay_{$this->booking->id}");
        if(!$paymentId){
            return route('payments.cancel', ['paymentId' => encrypt($payment->id)]);
        }
        $this->url = env('RAZOR_PAY_API_URL', "https://api.razorpay.com/v1/payments/$paymentId");

        $response = Http::withBasicAuth($this->config['key_id'], $this->config['secret_key'])
            ->get($this->url);

        $responseData= $response->json();

        if ($response->successful()) {
            if (in_array($responseData['status'], ['authorized', 'captured'])) {
                return route('payments.success', ['paymentId' => encrypt($payment->id)]);
            } else {
                return route('payments.cancel', ['paymentId' => encrypt($payment->id)]);
            }
        } else {
            return route('payments.cancel', ['paymentId' => encrypt($payment->id)]);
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
        $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id);
        return $payment;
    }
}
