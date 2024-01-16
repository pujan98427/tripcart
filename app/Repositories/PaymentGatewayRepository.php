<?php

declare(strict_types = 1);

namespace App\Repositories;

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

}
