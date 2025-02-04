<?php

declare(strict_types=1);

namespace App\CustomPayments;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Exceptions\PaymentException;
use App\Models\Booking;
use App\Models\CustomPayment\CustomPayment as PaymentModel;
use Exception;
use Illuminate\Support\Facades\Route;

class BookNowAndPayLater extends Payment
{
    protected Booking $booking;

    public function processPayment(): string
    {
        try {
            $paymentGateway = $this->paymentGatewayRepository->firstOrFail(
                PaymentGatewayType::BOOK_NOW_AND_PAY_LATER->value
            );
            $paymentData = [
                'payment_gateway_id' => $paymentGateway->id,
                'booking_id' => $this->booking->id,
                'status' => PaymentStatusType::PENDING,
                'amount' => $this->booking->amount,
            ];

            $payment = $this->paymentRepository->create($paymentData);
            return route('payments.success', ['paymentId' => encrypt($payment->id)]);
        } catch (Exception $exception) {
            throw new PaymentException($exception->getMessage());
        }
    }

    public function success(array $request, PaymentModel $payment): PaymentModel|null
    {
        return $payment;
    }

    public function setConfig(): void
    {
    }

    public function setBooking(Booking $booking): void
    {
        $this->booking = $booking;
    }
}
