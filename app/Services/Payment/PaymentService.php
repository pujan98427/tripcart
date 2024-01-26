<?php

declare(strict_types = 1);

namespace App\Services\Payment;

use App\Exceptions\ClassNotFoundException;
use App\Models\Booking;
use App\Models\Payment as PaymentModel;
use App\Payments\Payment;

class PaymentService
{
    private Payment $payment;

    public function setPayment(string $paymentGatewayType): void
    {
        $paymentClass = "App\Payments\\" . ucfirst($paymentGatewayType);
        if (!class_exists($paymentClass)) {
            throw new ClassNotFoundException(sprintf('Class not found for payment type %s', $paymentGatewayType));
        }

        $this->payment = app($paymentClass);
    }

    public function processPayment(
        Booking $booking,
        string $paymentGatewayType
    ): string {
        $this->setPayment($paymentGatewayType);
        $this->payment->setBooking($booking);

        return $this->payment->processPayment();
    }

    public function success(string $paymentGatewayType, array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setPayment($paymentGatewayType);

        return $this->payment->success($request, $payment);
    }

    public function cancelPayment(string $paymentGatewayType, PaymentModel $payment): bool
    {
        $this->setPayment($paymentGatewayType);
        return $this->payment->cancelPayment($payment);
    }
}
