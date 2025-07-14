<?php

declare(strict_types=1);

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
    ) {}

    abstract public function processPayment();

    abstract public function success(array $request, PaymentModel $payment): PaymentModel|null;

    abstract public function setConfig(): void;

    public function getUserCredentials(): array
    {
        $this->paymentGateway = PaymentGateway::with(["credentialFields.agencyCredential"])->whereHas('credentialFields.agencyCredential')->where('type',$this->paymentGatewayType)->first();
        if($this->paymentGateway){
            $credentials = [];
            foreach($this->paymentGateway->credentialFields as $credentialField){
                if (!empty($credentialField->agencyCredential)){
                    $credentials[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                }
            }
            return $credentials;
        }
        throw new UserPaymentCredentialNotFoundException('User payment credential not found for payment');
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
            'booking_id'         => $this->booking->id,
            'status'             => $status,
            'token'              => $token,
            'is_due_payment'     => $this->booking->paying_due_amount ?? false,
            'amount'             => $this->getPaymentAmount(),
            'session_id'         => session()->getId()
        ];

        return $this->paymentRepository->create($paymentData);
    }

    public function getPaymentAmount()
    {
        if ($this->booking->paying_due_amount === true) {
            return $this->booking->amount - $this->booking->paid_amount;
        }
        return $this->booking->deposit_amount ? $this->booking->deposit_amount : $this->booking->amount;
    }
}
