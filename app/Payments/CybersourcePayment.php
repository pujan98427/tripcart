<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Models\Agency;
use App\Models\Payment as PaymentModel;
use App\Services\Booking\BookingService;
use CyberSource\Api\PaymentsApi;
use CyberSource\Authentication\Core\MerchantConfig;
use CyberSource\Model\CreatePaymentRequest;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class CybersourcePayment extends Payment
{
    private PaymentsApi $provider;
    private MerchantConfig $merchantConfig;

    public function processPayment(): string | int
    {
        try {
            $currency = BookingService::getCurrencyCode($this->booking, true);
            $this->setConfig();
            $this->setProvider();

            $orderAmount = $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;

            // Create payment record in DB with status 'STARTED'
            $payment = $this->createPayment(PaymentStatusType::STARTED);

            $paymentRequest = $this->buildPaymentRequest($orderAmount, $currency);

            $response = $this->provider->createPayment($paymentRequest);

            if (isset($response['id']) && $response['status'] === 'AUTHORIZED') {
                // Save the payment ID or token in the database for later reference
                $this->paymentRepository->updateStatus(
                    $payment,
                    PaymentStatusType::PENDING,
                    $this->booking->user_id
                );

                // Redirect user to Cybersource hosted page or continue with capturing the payment
                return $response['id'];  // Normally this will be a redirection or confirmation step
            }

            if (isset($response['error'])) {
                throw new PaymentException($response['error']['message']);
            }

            throw new PaymentException('Cybersource Payment process error');
        } catch (Exception $exception) {
            Log::error('Cybersource payment process failed: ' . $exception->getMessage());
            throw new PaymentException($exception->getMessage());
        }
    }

    public function setConfig(): void
    {
        $this->setPaymentGatewayType(PaymentGatewayType::CYBERSOURCE);
        $userCredentials = $this->getUserCredentials();

        $this->merchantConfig = new MerchantConfig();
        $this->merchantConfig->setMerchantID($userCredentials[PaymentGatewayCredentialFieldKeyType::PUBLIC->value]);
        $this->merchantConfig->setApiKeyID($userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value]);
        $this->merchantConfig->setSecretKey($userCredentials[PaymentGatewayCredentialFieldKeyType::SECRET->value]);
        $this->merchantConfig->setRunEnvironment(
            config('payment.mode') !== 'live'
                ? 'https://apitest.cybersource.com'
                : 'https://api.cybersource.com'
        );
    }

    private function setProvider(): void
    {
        $this->provider = new PaymentsApi($this->merchantConfig);
    }

    private function buildPaymentRequest(float $amount, string $currency): CreatePaymentRequest
    {
        return new CreatePaymentRequest([
            'clientReferenceInformation' => ['code' => 'CYBS_Test_123456'],
            'processingInformation' => ['capture' => true],
            'paymentInformation' => [
                'card' => [
                    'number' => $this->booking->card_number,
                    'expirationMonth' => $this->booking->expiry_month,
                    'expirationYear' => $this->booking->expiry_year,
                    'securityCode' => $this->booking->cvv
                ]
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => $amount,
                    'currency' => $currency
                ],
                'billTo' => [
                    'firstName' => $this->booking->first_name,
                    'lastName' => $this->booking->last_name,
                    'address1' => $this->booking->address,
                    'postalCode' => $this->booking->postal_code,
                    'locality' => $this->booking->city,
                    'administrativeArea' => $this->booking->state,
                    'country' => $this->booking->country,
                    'email' => $this->booking->email
                ]
            ]
        ]);
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setConfig();
        $this->setProvider();

        $response = $this->provider->capturePayment($request['id']);

        if (
            isset($response['status']) &&
            $response['status'] === 'COMPLETED' &&
            $payment['session_id'] === session()->getId() &&
            $this->verifyAmount($response) &&
            $this->paymentRepository->updateStatus($payment, PaymentStatusType::COMPLETED, $this->booking->user_id)
        ) {
            return $payment;
        } else {
            Log::error("Payment error for id: $payment->id. Response json: " . json_encode($response));
        }

        return null;
    }

    private function verifyAmount(array $response): bool
    {
        if (!empty($amountDetail = $response['orderInformation']['amountDetails'])) {
            if ((float)$amountDetail['totalAmount'] == (float)$this->booking->amount) {
                return true;
            }
        }

        return false;
    }
}
