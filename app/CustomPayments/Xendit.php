<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
use Illuminate\Support\Facades\Http;

class Xendit extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->url = env('XENDIT_API_URL', 'https://api.xendit.co/v2/invoices');
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $invoiceData = $this->getInvoiceData($payment);
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode($this->config['secret_key']),
            'Content-Type' => 'application/json',
        ])
        ->post($this->url, $invoiceData);

        if ($response->successful()) {
            $responseData = $response->json();
            $payment->update(['token' => $responseData['id'], 'session_id' => $responseData['id']]);
            return $responseData['invoice_url'];
        }

        throw new \Exception('Failed to create invoice: ' . $response->body());
    }

    public function setConfig() : void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::XENDIT);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'secret_key' => $userCredentials['secret'],
        ];
    }

    public function success(array $request, PaymentModel $payment): ?PaymentModel
    {
        $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
        parent::incrementBookingCounter($payment);
        return $payment->refresh();
    }

    private function getPaymentUrls($payment): array
    {
        return [
            'success_redirect_url' => secureURL(route('payments.custom.success', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
            'failure_redirect_url'  => secureURL(route('payments.custom.cancel', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
        ];
    }   

    private function getInvoiceData(PaymentModel $payment)
    {
        $redirectUrls = $this->getPaymentUrls($payment);
        $currency        = BookingService::getCurrencyCode($this->booking, true);

        return [
            'external_id' => "Tour Booking",
            'amount' => $this->booking->amount,
            'description' => 'Booking',
            'invoice_duration' => 86400, // 1 day
            'success_redirect_url' => $redirectUrls['success_redirect_url'],
            'failure_redirect_url' => $redirectUrls['failure_redirect_url'],
            'currency' => $currency,
        ];
    }
}