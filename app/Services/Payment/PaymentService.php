<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Exceptions\ClassNotFoundException;
use App\Models\Booking;
use App\Models\Payment as PaymentModel;
use App\Observers\BookingObserver;
use App\Observers\PaymentObserver;
use App\Payments\Payment;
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
        if (request()->has('reference')) {
            session(['payment-success-trip' => request()->only(['reference', 'trip'])]);
        }
        return $this->payment->processPayment();
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        $booking = $payment->booking;
        $this->setPayment($payment->paymentGateway->type->value);
        if ($payment->is_due_payment) {
            $payment->booking->paying_due_amount = true;
        }
        $this->payment->setBooking($booking);
        if ($booking) {
            $bookingObserver = new BookingObserver();
            if (
                $booking->created_at &&
                $booking->updated_at &&
                $booking->created_at->diffInSeconds($booking->updated_at) < 40
            ) {
                $bookingObserver->created($booking);
            } else {
                $bookingObserver->updated($booking);
            }
        }
        $paymentObserver = new PaymentObserver();

        $isRecentlyCreated = $payment->created_at
            && $payment->updated_at
            && $payment->created_at->diffInSeconds($payment->updated_at) < 40;

        if ($isRecentlyCreated) {
            $paymentObserver->created($payment);
        } else {
            $paymentObserver->updated($payment);
        }

        if ($booking->is_payment_settled) {
            $paymentObserver->completed($payment);
        }
        return $this->payment->success($request, $payment);
    }

    public function cancelPayment(PaymentModel $payment): bool
    {
        $this->setPayment($payment->paymentGateway->type->value);

        return $this->payment->cancelPayment($payment, $payment->booking->user_id);
    }
}
