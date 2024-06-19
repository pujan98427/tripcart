<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\GatewayMethod;
use App\Models\PaymentGateway;
use Illuminate\Database\Eloquent\Collection;

class PaymentGatewayMethodRepository
{
    public function findAll(): Collection
    {
        return GatewayMethod::query()
            ->orderBy('sort_order')
            ->get();
    }
    public function activePaymentGateways(): Collection
    {
        return PaymentGateway::query()
            ->where('is_active', true)
            ->get();
    }
}
