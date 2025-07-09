<?php

declare(strict_types=1);

namespace App\Http\Resources\PaymentGateway;

use App\Enums\PaymentGatewayType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class PaymentGatewayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'payment_label' => optional($this->label)->payment_label,
            'icon' => $this->icon,
            'type' => $this->type,
            'description' => $this->description,
            'is_active' => optional($this->label)->is_active,
            'credential_fields' => $this->credentialFields->map(function ($credentialField) {
                $credential = optional($credentialField->credential);
                if($this->type->value==PaymentGatewayType::BANK_TRANSFER->value){
                    $credentialValue = $credential->value?json_decode($credential->value):[];
                }else{
                    $credentialValue = $credential->value?Crypt::decryptString($credential->value):'';
                }
                return [
                    'field_name' => $credentialField->field_name,
                    'key_type' => $credentialField->key_type,
                    'label' => $credentialField->label,
                    'credential' => $credentialValue,
                    'description' => $credentialField->description,
                ];
            })
        ];
    }
}
