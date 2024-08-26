<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentPlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->title,
            'description' => $this->description,
            'monthly_string' => $this->monthly_stripe_string,
            'monthly_charge' => $this->monthly_charge,
            'annual_string' => $this->annual_stripe_string,
            'annual_charge' => $this->annual_charge,
            'features' => $this->features
        ];
    }
}
