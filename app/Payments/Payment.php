<?php

declare(strict_types = 1);

namespace App\Payments;

use App\Enums\PaymentGatewayType;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Repositories\PaymentGatewayRepository;
use Illuminate\Support\Facades\Crypt;

abstract class Payment
{
    protected array $config = [];
    protected PaymentGatewayType $paymentGatewayType;

    abstract public function createPayment(): string;

    abstract public function processPayment(array $requestToken): bool;

    abstract public function setConfig(): void;

    public function __construct(
        protected readonly PaymentGatewayRepository $paymentGatewayRepository,
    ) {
    }

    /**
     * @throws UserPaymentCredentialNotFoundException
     */
    public function getUserCredentials(): array
    {
        $paymentGateway = $this->paymentGatewayRepository->getUserCredentialsByUserIdAType(
            auth()->id(),
            $this->paymentGatewayType
        );

        if ($paymentGateway->userCredentials->isEmpty()) {
            throw new UserPaymentCredentialNotFoundException('User payment credential not found for payment');
        }
        $credentialFields = $paymentGateway->credentialFields->toArray();
        $userCredentials = $paymentGateway->userCredentials->toArray();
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

    public function setPaymentGatewayType(PaymentGatewayType $paymentGatewayType): void
    {
        $this->paymentGatewayType = $paymentGatewayType;
    }


}
