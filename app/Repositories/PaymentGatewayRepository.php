<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PaymentGatewayType;
use App\Models\PaymentGateway;
use Illuminate\Database\Eloquent\Collection;

class PaymentGatewayRepository
{
    public function findAll(): Collection
    {
        return PaymentGateway::query()->select('name', 'type', 'description')->get();
    }

    /**
     * @param string $paymentGateWay
     * @return PaymentGateway
     */
    public function firstOrFail(string $paymentGateWay): PaymentGateway
    {
        /** @var PaymentGateway $paymentGateWay */
        $paymentGateWay = PaymentGateway::query()
            ->with(['credentialFields'])
            ->where(['type' => $paymentGateWay])
            ->firstOrFail();

        return $paymentGateWay;
    }


    public function getUserCredentialsByUserIdAType(int $userId, PaymentGatewayType $type): PaymentGateway
    {
        /** @var PaymentGateway $paymentGateway */
        $paymentGateway = PaymentGateway::query()
            ->whereHas('credentialFields')
            ->whereHas(
                'userCredentials', function ($q) use ($userId) {
                $q->where('user_id', '=', $userId);
            }
            )
            ->where('type', '=', $type->value)
            ->first();

        return $paymentGateway;
    }
}
