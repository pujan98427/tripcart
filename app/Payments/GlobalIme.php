<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use App\Services\PaymentGateway\HBL\Payment as HBLPayment;
use App\Services\PaymentGateway\HBL\SecurityData;

class GlobalIme extends Payment
{
    protected string $url;

    static private string $insKey;

    public function processPayment(): string
    {
        $this->url = env('GLOBAL_IME_API_URL', 'https://uat-bank-getpay.nchl.com.np/ecom-web-checkout/v1/secure-merchant/transactions');
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment->id);
        $currency        = BookingService::getCurrencyCode($this->booking, true);
        $amount          = $this->booking->deposit_amount ?: $this->booking->amount;
        $papInfo = $this->config['pap_info'];
        $oprKey = $this->config['opr_key'];
        $paymentId = $payment->id;
        self::$insKey = base64_encode(hash('sha256', $paymentId . $oprKey, true));

        // TODO:need to work here
        try {
            // update here
        } catch (\Exception $e) {
            \Log::info($e->getMessage());
        }
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::GLOBAL_IME);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'pap_info' => $userCredentials['pap_info'],
            'opr_key' => $userCredentials['opr_key'],
        ];
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id);
        return $payment;
    }

    private function getPaymentUrls($orderId): array
    {
        $encryptedOrderId = encrypt($orderId);
        return [
            'success_url' => secureURL(route('payments.success', ['paymentId' => $encryptedOrderId])),
            'fail_url' => secureURL(route('payments.declined', ['paymentId' => $encryptedOrderId])),
        ];
    }
}
