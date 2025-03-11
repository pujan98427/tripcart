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

    static private string $insKey;

    public function processPayment() : string
    {
        $this->url = env('GLOBAL_IME_API_URL', 'https://uat-bank-getpay.nchl.com.np/ecom-web-checkout/v1/secure-merchant/transactions');
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment->id);
        $paymentId = $payment->id;
        $options = $this->getOptionsForPayload($this->booking, $redirectUrls);

        Session::put("global_ime_payment_options_$paymentId", $options);
        return route('global-ime-pay', ['session_id' => $paymentId, 'endpoint_url' => $this->url]);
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
        $leadTraveller = $booking->leadTraveller;
        $agency = agency();
        $currency = BookingService::getCurrencyCode($this->booking, true);
        $options = [
            "userInfo" => [
                "name" => $leadTraveller->full_name,
                "email" => $leadTraveller->email,
                "state" => "",
                "country" => $leadTraveller->nationality,
                "zipcode" => "",
                "city" => "",
                "address" => "",
            ],
            "clientRequestId" => "booking$booking->id",
            "papInfo" => $this->config['pap_info'],
            "oprKey" => $this->config['opr_key'],
            "insKey" => "",
            "websiteDomain" =>  "http://localhost:8000", //update this with certain agency for testing
            "price" => (int) ($booking->deposit_amount ?: $booking->amount),
            "businessName" => $agency->title,
            "imageUrl" => "https://dev-tripcart.codewingsaas.com/images/tripCartLogoMain.svg", // need to update this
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
            "orderInformationUI" => '<div>
                    <h3>'. $agency->title .'</h3>
                    <div class="item" style="margin-bottom: 20px;">
                        <div class="item">
                            
                            <p>'. $booking->trip->name .'</p>
                            <span>' . $currency . (int) ($booking->deposit_amount ?: $booking->amount) .'</span>
                        </div>
                    </div>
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
}
