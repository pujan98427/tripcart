<?php

declare(strict_types = 1);

namespace App\Http\Resources\UserPaymentGatewayCredential;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPaymentGatewayCredentialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'payment_gateway_credential_field_id' => $this->get('payment_gateway_credential_field_id'),
            'label' => $this->get('label'),
            'key_type' => $this->get('key_type'),
            'field_name' => $this->get('field_name'),
            'value' => $this->get('value')
        ];
    }
}
