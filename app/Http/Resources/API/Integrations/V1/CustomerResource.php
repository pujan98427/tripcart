<?php

namespace App\Http\Resources\API\Integrations\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $address = $this->clientUserAddress;

        return [
            'name' => $this->name,
            'email' => $this->email,
            'is_email_verified' => !is_null($this->email_verified_at),
            'phone' => $this->phone,
            'avatar' => $this->avatar,
            'is_active' => (bool) $this->is_active,
            'last_login_at' => $this->last_login_at,
            'address' => $address ? [
                'company_name'    => $address->company_name,
                'billing_name'    => $address->billing_name,
                'billing_address' => $address->billing_address,
                'city'            => $address->city,
                'zip_postal'      => $address->zip_postal,
                'tax_vat_no'      => $address->tax_vat_no,
                'country'         => $address->country?->name ?? null,
                'country_id'      => $address->country_id,
            ] : null,
        ];
    }
}