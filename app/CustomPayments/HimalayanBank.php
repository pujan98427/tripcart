<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Services\CustomBooking\BookingService;
use App\Services\PaymentGateway\HBL\Payment as HBLPayment;
use App\Services\PaymentGateway\HBL\SecurityData;

class HimalayanBank extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->setConfig();
        $payment  = $this->createPayment(PaymentStatusType::STARTED);
        $redirectUrls = $this->getPaymentUrls($payment);
        $currency        = BookingService::getCurrencyCode($this->booking, true);
        $amount          = $this->booking->deposit_amount ?: $this->booking->amount;
        SecurityData::$AccessToken = $this->config['apiKey'];
        SecurityData::$EncryptionKeyId = $this->config['encryptionKeyId'];
        $hblPayment = new HBLPayment();
        $joseResponse = $hblPayment->ExecutePaymentNow(
            $this,
            $currency,
            $amount,
            $redirectUrls['success_url'],
            $redirectUrls['fail_url'],
            $redirectUrls['cancel_url'],
            $redirectUrls['backend_url'],
        );
        $response_obj = json_decode($joseResponse);
        return $response_obj->response->Data->paymentPage->paymentPageURL;
    }
    
    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::HIMALAYAN_BANK);
        $userCredentials = $this->getUserCredentials();
        $this->config = [
            'apiKey' => $userCredentials['apikey'],
            'encryptionKeyId' => $userCredentials['encryptionKeyId'],
            'officeId' => $userCredentials['officeId'],
            'merchantSigningPrivateKey' => $userCredentials['merchantSigningPrivateKey'],
            'merchantDecryptionPrivateKey' => $userCredentials['merchantDecryptionPrivateKey'],
            'pacoSigningPublicKey' => $userCredentials['pacoSigningPublicKey'],
            'pacoEncryptionPublicKey' => $userCredentials['pacoEncryptionPublicKey'],
        ];
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $payment->fill(['status' => PaymentStatusType::COMPLETED])->save();
        parent::incrementBookingCounter($payment);
        return $payment->refresh();
    }

    private function getPaymentUrls($payment): array
    {
        return [
            'success_url' => secureURL(route('payments.custom.success', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
            'fail_url' => secureURL(route('payments.custom.declined', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
            'cancel_url'  => secureURL(route('payments.custom.cancel', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
            'backend_url' => secureURL(route('payments.custom.success', ['payment_code' => $payment->payment_code, 'payment_flag' => $payment->payment_flag])),
        ];
    }

    // Get the values from the config property 
    public function getConfig($arg): string|null
    {
        return $this->config[$arg] ?? null;
    }
}