<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use Illuminate\Support\Facades\Session;

class GlobalIme extends Payment
{
    protected string $url;

    public function processPayment() : string
    {
        $this->url = env('GLOBAL_IME_API_URL', 'https://uat-bank-getpay.nchl.com.np/ecom-web-checkout/v1/secure-merchant/transactions');
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment->id);
        $paymentId = $payment->id;
        $options = $this->getOptionsForPayload($this->booking, $redirectUrls);

        Session::put("global_ime_payment_options_$paymentId", $options);
        return route('global-ime-initialize', ['session_id' => $paymentId, 'endpoint_url' => $this->url]);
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

    public function getOptionsForPayload($booking, $redirectUrls): array
    {
        $agency = agency();
        $websiteDomain = env('APP_ENV') === "local" ?  "http://localhost:8000" : userDomain();
        $currency = BookingService::getCurrencyCode($booking, true);
        $amount = (int) ($booking->deposit_amount ?: $booking->amount);
        $agencyImage = $this->getAgencyImage() ?? '';
        $options = [
            "userInfo" => [
                "name" => "",
                "email" => "",
                "state" => "",
                "country" => "",
                "zipcode" => "",
                "city" => "",
                "address" => "",
            ],
            "clientRequestId" => "booking$booking->id",
            "papInfo" => $this->config['pap_info'],
            "oprKey" => $this->config['opr_key'],
            "insKey" => "",
            "websiteDomain" =>  rtrim($websiteDomain, '/'),
            "price" => $amount,
            "businessName" => $agency->title,
            "imageUrl" => "",
            "currency" => $currency,
            "prefill" => [
                "name" => true,
                "email" => true,
                "state" => true,
                "city" => true,
                "address" => true,
                "zipcode" => true,
                "country" => true,
            ],
            "callbackUrl" => [
                "successUrl" => $redirectUrls['success_url'],
                "failUrl" => $redirectUrls['fail_url'],
            ],
            "themeColor" => "#5662FF",
            "orderInformationUI" => '<div style="margin-block-end: 24px; max-width: 600px; margin-block-start: clamp(50px, 5vw, 100px);">
                    <div style="margin-block-end: 24px; display: flex; align-items: center; gap: 8px;">' .
                        ($agencyImage ? '<img alt="logo" src="' . $agencyImage . '" style="object-fit: contain; max-width: clamp(50px, 5vw, 120px);">' : "")
                        . '<h1 style="font-family: Inter, sans-serif; font-size: clamp(1.5rem, 1.234rem + 0.8511vw, 2rem); font-weight: 600; line-height: 1.4; margin: 0;">' . $agency->title . '</h1>
                    </div>
                    <p style="font-family: Inter, sans-serif; margin-block-start: 0; margin-block-end: 16px; font-size: clamp(1.5rem, 1.234rem + 0.8511vw, 2rem); font-weight: 600; line-height: 1.4;">' . $booking->trip->name . '</p>
                    <span style="font-family: Inter, sans-serif; font-size: clamp(1.125rem, 0.9255rem + 0.6383vw, 1.5rem); font-weight: 600; line-height: 1.4; color: #2A85FF;">
                        ' . $currency . ' ' . $amount . '
                    </span>
                </div>',
            ];

        return (array) $options;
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

    private function getAgencyImage() : string|null
    {
        $ls = layoutSettings();
        $logo = null;
        if (
            $siteLogo = collect($ls)
            ->where("slug", "site_logo")
            ->first()
        ) {
            $logo = $siteLogo["options"]["path"];
        }
        return $logo;
    }
}
