<?php

declare(strict_types = 1);

namespace App\Services\Payment;

use App\Exceptions\ClassNotFoundException;
use App\Models\Booking;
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

    public function processPayment(Booking $order, string $paymentGatewayType): string
    {
        $this->setPayment($paymentGatewayType);
        $this->payment->setBooking($order);

        return $this->payment->processPayment();
    }

    public function success(string $paymentGatewayType, array $request): bool
    {
        $this->setPayment($paymentGatewayType);

        return $this->payment->success($request);
    }

    public function cancelPayment(string $paymentGatewayType, \App\Models\Payment $payment): bool
    {
        $this->setPayment($paymentGatewayType);
        return $this->payment->cancelPayment($payment);
    }
}
