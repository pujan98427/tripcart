<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Exceptions\ClassNotFoundException;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use App\CustomPayments\Payment;
use App\Enums\PaymentStatusType;
use Illuminate\Support\Str;

class CustomPaymentService
{
    private Payment $payment;

    public function setPayment(string $paymentGatewayType): void
    {
        $paymentClass = "App\CustomPayments\\" . Str::ucfirst(Str::camel($paymentGatewayType));

        if (!class_exists($paymentClass)) {
            throw new ClassNotFoundException(sprintf('Class not found for payment type %s', $paymentGatewayType));
        }

        $this->payment = app($paymentClass);
    }

    public function processPayment(
        PaymentModel $booking,
        string $paymentGatewayType
    ): string | int {
        $this->setPayment($paymentGatewayType);
        $this->payment->setBooking($booking);
        if (request()->has('reference')) {
            session(['payment-success-trip' => request()->only(['reference', 'trip'])]);
        }
        return $this->payment->processPayment();
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setPayment($payment->paymentGateway->type->value);

        $this->payment->setBooking($payment->booking);

        return $this->payment->success($request, $payment);
    }

    public function cancelPayment(PaymentModel $payment)
    {
        $payment->fill(['status'=>PaymentStatusType::CANCELED])->save();
    }
}
