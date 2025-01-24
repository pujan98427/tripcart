<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\UserPaymentCredentialNotFoundException;
use App\Models\CustomPayment\CustomPayment;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\Models\PaymentGateway;
use App\Repositories\PaymentGatewayRepository;
use App\Repositories\PaymentRepository;
use Illuminate\Support\Facades\Crypt;
use App\Services\CustomPayment\CustomPaymentService;

abstract class Payment
{
    protected array $config = [];
    protected PaymentGatewayType $paymentGatewayType;
    protected PaymentGateway $paymentGateway;
    protected CustomPayment $booking;

    public function __construct(
        protected readonly PaymentGatewayRepository $paymentGatewayRepository,
        protected readonly PaymentRepository $paymentRepository,
        protected readonly CustomPaymentService $customPaymentService
    ) {}

    abstract public function processPayment();

    abstract public function success(array $request, PaymentModel $payment): PaymentModel|null;

    abstract public function setConfig(): void;

    public function getUserCredentials(): array
    {
        $this->paymentGateway = PaymentGateway::with(["credentialFields.agencyCredential"])->whereHas('credentialFields.agencyCredential')->where('type', $this->paymentGatewayType)->first();
        if ($this->paymentGateway) {
            $credentials = [];
            foreach ($this->paymentGateway->credentialFields as $credentialField) {
                $credentials[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
            }
            return $credentials;
        }
        throw new UserPaymentCredentialNotFoundException('User payment credential not found for payment');
    }

    public function setPaymentGatewayType(PaymentGatewayType $paymentGatewayType): void
    {
        $this->paymentGatewayType = $paymentGatewayType;
    }

    public function setBooking(CustomPayment $booking): void
    {
        $this->booking = $booking;
    }

    protected function createPayment(PaymentStatusType $status, string $token = null)
    {
        $currency = currencyDetails(agency('currency'));
        $this->booking->fill([
            'payment_gateway_id' => $this->paymentGateway->id,
            'status' => $status,
            'token' => $token,
            'currency' => strtoupper($currency['code']) . " " . $currency['symbol'],
        ])->save();
        $this->booking = $this->booking->refresh();
        return $this->booking;
    }

    protected function incrementBookingCounter(CustomPayment $booking)
    {
        $this->customPaymentService->incrementCounterByFlag($booking);
    }
}
