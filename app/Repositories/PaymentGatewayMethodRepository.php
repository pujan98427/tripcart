<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\GatewayMethod;
use Illuminate\Database\Eloquent\Collection;

class PaymentGatewayMethodRepository
{
    public function findAll(): Collection
    {
        return GatewayMethod::query()
                ->with(['conset'])
                ->orderBy('sort_order')
                ->get();
    }
}
