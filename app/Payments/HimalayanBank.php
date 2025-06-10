<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use App\Services\PaymentGateway\HBL\Payment as HBLPayment;
use App\Services\PaymentGateway\HBL\SecurityData;

class HimalayanBank extends Payment
{
    protected string $url;

    public function processPayment(): string
    {
        $this->setConfig();
        if ($this->booking->deposit_amount) {
            $payment  = $this->createPayment(PaymentStatusType::COMPLETED);
        } else {
            $payment  = $this->createPayment(PaymentStatusType::PENDING);
        }
        $redirectUrls = $this->getPaymentUrls($payment->id);
        $currency        = BookingService::getCurrencyCode($this->booking, true);
        $amount          = $this->getPaymentAmount();
        SecurityData::$AccessToken = $this->config['apiKey'];
        SecurityData::$EncryptionKeyId = $this->config['encryptionKeyId'];
        $hblPayment = new HBLPayment();
        try {
            $joseResponse = $hblPayment->ExecutePaymentNow(
                $this->config['officeId'],
                $this->config['merchantSigningPrivateKey'],
                $this->config['merchantDecryptionPrivateKey'],
                $this->config['pacoSigningPublicKey'],
                $this->config['pacoEncryptionPublicKey'],
                $currency,
                $amount,
                $redirectUrls['success_url'],
                $redirectUrls['fail_url'],
                $redirectUrls['cancel_url'],
                $redirectUrls['backend_url'],
                $this->booking->trip->name,
            );
            $response_obj = json_decode($joseResponse);
            return $response_obj->response->Data->paymentPage->paymentPageURL;
        } catch (\Exception $e) {
            \Log::info($e->getMessage());
            return $redirectUrls['fail_url'];
        }
        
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
        $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id);
        return $payment;
    }

    private function getPaymentUrls($orderId): array
    {
        $encryptedOrderId = encrypt($orderId);
        return [
            'success_url' => secureURL(route('payments.success', ['paymentId' => $encryptedOrderId])),
            'fail_url' => secureURL(route('payments.declined', ['paymentId' => $encryptedOrderId])),
            'cancel_url'  => secureURL(route('payments.cancel', ['paymentId' => $encryptedOrderId])),
            'backend_url' => secureURL(route('agency.home')),
        ];
    }

    // Get the values from the config property 
    public function getConfig($arg): string|null
    {
        return $this->config[$arg] ?? null;
    }
}