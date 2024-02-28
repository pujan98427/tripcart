<?php

declare(strict_types = 1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Models\Booking;
use App\Models\Payment as PaymentModel;
use App\Models\PaymentGateway;
use App\Repositories\PaymentGatewayRepository;
use App\Repositories\PaymentRepository;
use Illuminate\Support\Facades\Crypt;

abstract class Payment
{
    protected array $config = [];
    protected PaymentGatewayType $paymentGatewayType;
    protected PaymentGateway $paymentGateway;
    protected Booking $booking;

    public function __construct(
        protected readonly PaymentGatewayRepository $paymentGatewayRepository,
        protected readonly PaymentRepository $paymentRepository,
    ) {
    }

    abstract public function processPayment(): string | int;

    abstract public function success(array $request, PaymentModel $payment): PaymentModel|null;

    abstract public function setConfig(): void;

    /**
     * @throws UserPaymentCredentialNotFoundException
     */
    public function getUserCredentials(): array
    {
        $this->paymentGateway = $this->paymentGatewayRepository->getUserCredentialsByUserIdAndType(
            $this->booking->user_id,
            $this->paymentGatewayType
        );

        if ($this->paymentGateway->userCredentials->isEmpty()) {
            throw new UserPaymentCredentialNotFoundException('User payment credential not found for payment');
        }
        $credentialFields = $this->paymentGateway->credentialFields->toArray();
        $userCredentials = $this->paymentGateway->userCredentials->toArray();
        $credentials = [];

        foreach ($userCredentials as $userCredential) {
            $fieldId = $userCredential['payment_gateway_credential_field_id'];
            foreach ($credentialFields as $credentialField) {
                if ($credentialField['id'] === $fieldId) {
                    $credentials[$credentialField['key_type']] = Crypt::decryptString($userCredential['value']);
                }
            }
        }

        return $credentials;
    }

    public function cancelPayment(PaymentModel $payment, int $userId): bool
    {
        return $this->paymentRepository->updateStatus($payment, PaymentStatusType::CANCELED, $userId);
    }

    public function setPaymentGatewayType(PaymentGatewayType $paymentGatewayType): void
    {
        $this->paymentGatewayType = $paymentGatewayType;
    }

    public function setBooking(Booking $booking): void
    {
        $this->booking = $booking;
    }

    protected function createPayment(PaymentStatusType $status, string $token = null): PaymentModel
    {
        $paymentData = [
            'payment_gateway_id' => $this->paymentGateway->id,
            'booking_id' => $this->booking->id,
            'status' => $status,
            'token' => $token,
            'session_id' => session()->getId()
        ];

        return $this->paymentRepository->create($paymentData);
    }
}
