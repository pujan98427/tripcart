<?php

declare(strict_types = 1);

namespace App\Services\PaymentGateway;

use App\Repositories\PaymentGatewayRepository;
use Illuminate\Database\Eloquent\Collection;

class PaymentGatewayService
{
    public function __construct(private readonly PaymentGatewayRepository $paymentGatewayRepository)
    {
    }

    public function findAll(): Collection
    {
        return $this->paymentGatewayRepository->findAll();
    }
}
