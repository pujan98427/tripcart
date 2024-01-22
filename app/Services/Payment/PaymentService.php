<?php

declare(strict_types = 1);

namespace App\Services\Payment;

use App\Exceptions\ClassNotFoundException;
use App\Payments\Payment;

class PaymentService
{
    private Payment $payment;
    private string $paymentGatewayType;

    public function setPayment(): void
    {
        $paymentClass = "App\Payments\\" . ucfirst($this->paymentGatewayType);
        if (!class_exists($paymentClass)) {
            throw new ClassNotFoundException(sprintf('Class not found for payment type %s', $this->paymentGatewayType));
        }

        $this->payment = app($paymentClass);
    }

    public function createPayment(string $paymentGatewayType): string
    {
        $this->paymentGatewayType = $paymentGatewayType;
        $this->setPayment();
        return $this->payment->createPayment();
    }

    public function processPayment(string $paymentGatewayType, array $request): bool
    {
        $this->paymentGatewayType = $paymentGatewayType;
        $this->setPayment();

        return $this->payment->processPayment($request);
    }

}
