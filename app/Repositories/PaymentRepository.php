<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PaymentStatusType;
use App\Models\Payment;

class PaymentRepository
{
    public function create(array $data): Payment
    {
        /** @var Payment $payment */
        $payment = Payment::query()->create($data);

        return $payment;
    }

    public function updateStatus(Payment $payment, PaymentStatusType $status, int $userId): bool
    {
        if ($status === PaymentStatusType::CANCELED && $payment->status == PaymentStatusType::COMPLETED) {
            return false;
        }

        if ($status !== PaymentStatusType::CANCELED
            && in_array($payment->status, [PaymentStatusType::COMPLETED, PaymentStatusType::CANCELED])
        ) {
            return false;
        }

        return (bool)Payment::query()
            ->whereHas('Booking', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('id', $payment->id)
            ->update(['status' => $status]);
    }

    public function updateTokenById(int $paymentId, string $token, int $userId): bool
    {
        return (bool)Payment::query()
            ->whereHas('Booking', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('id', $paymentId)
            ->update(['token' => $token]);
    }

    public function updatePaymentMethod(int $paymentId, string $paymentIntent, string $paymentMethod): bool
    {
        return (bool)Payment::query()
            ->where('id', $paymentId)
            ->update(['payment_method' => $paymentMethod, 'payment_intent' => $paymentIntent]);
    }
}
