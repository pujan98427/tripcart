<?php

declare(strict_types=1);

namespace App\Http\Resources\PaymentGateway;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class GatewayMethodConsetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $paymentGateway = [];
        if (optional($this->consent)->paymentGateway) {
            $paymentGateway = [
                'name' => optional($this->consent)->paymentGateway->name,
                'type' => optional($this->consent)->paymentGateway->type,
            ];
        }
        return [
            'name' => $this->name,
            'type' => $this->type,
            'default_gateway' => [
                'name' => $this->name,
                'type' => $this->type,
            ],
            'gateway_methods' => optional($this->consent)->gateway_method_ids,
            'privacy_consent' => optional($this->consent)->privacy_consent,
            'payment_gateway' => $paymentGateway,
        ];
    }
}
