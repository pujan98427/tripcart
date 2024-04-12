<?php

declare(strict_types = 1);

namespace App\Services\Payment;

use App\Exceptions\ClassNotFoundException;
use App\Models\Booking;
use App\Models\Payment as PaymentModel;
use App\Payments\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    private Payment $payment;

    public function setPayment(string $paymentGatewayType): void
    {
        $paymentClass = "App\Payments\\" . Str::ucfirst(Str::camel($paymentGatewayType));

        if (!class_exists($paymentClass)) {
            throw new ClassNotFoundException(sprintf('Class not found for payment type %s', $paymentGatewayType));
        }

        $this->payment = app($paymentClass);
    }

    public function processPayment(
        Booking $booking,
        string $paymentGatewayType
    ): string | int {
        $this->setPayment($paymentGatewayType);
        $this->payment->setBooking($booking);

        return $this->payment->processPayment();
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $this->setPayment($payment->paymentGateway->type->value);
        Log::info('Payment Gateway' . $payment->paymentGateway);
        Log::info('Payment Gateway Type Value' . $payment->paymentGateway->type->value);

        Log::info('Set payment value' . $this->setPayment($payment->paymentGateway->type->value));

        Log::info('Booking' . $payment->booking);
        $this->payment->setBooking($payment->booking);

        Log::info('Value of payment success function' . $this->payment->success($request, $payment));

        return $this->payment->success($request, $payment);
    }

    public function cancelPayment(PaymentModel $payment): bool
    {
        $this->setPayment($payment->paymentGateway->type->value);

        return $this->payment->cancelPayment($payment, $payment->booking->user_id);
    }
}
