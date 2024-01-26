<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PaymentStatusType;
use App\Models\Payment;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PaymentRepository
{
    public function create(array $data): Payment
    {
        /** @var Payment $payment */
        $payment = Payment::query()->create($data);

        return $payment;
    }

    public function updateStatus(Payment $payment, PaymentStatusType $status): bool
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
            ->where('id', $payment->id)
            ->update(['status' => $status]);
    }

    public function getByToken(string $token): Payment
    {
        $payment = Payment::whereToken($token)->first();

        if (!$payment) {
            throw new ModelNotFoundException();
        }

        return $payment;
    }

    public function updateTokenById(int $paymentId, string $token): bool
    {
        return (bool)Payment::query()
            ->where('id', $paymentId)
            ->update(['token' => $token]);
    }
}
