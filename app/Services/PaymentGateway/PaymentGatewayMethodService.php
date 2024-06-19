<?php

declare(strict_types = 1);

namespace App\Services\PaymentGateway;

use App\Repositories\PaymentGatewayMethodRepository;
use Illuminate\Database\Eloquent\Collection;

class PaymentGatewayMethodService
{
    public function __construct(private readonly PaymentGatewayMethodRepository $gatewayMethodRepository)
    {
    }

    public function findAll(): Collection
    {
        return $this->gatewayMethodRepository->findAll();
    }
    public function activePaymentGateways(): Collection
    {
        return $this->gatewayMethodRepository->activePaymentGateways();
    }

    public function consentStore(array $data): bool
    {
        return $this->gatewayMethodRepository->consentStore($data);        
    }
}
