<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TravelInsurancePlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'price' => $this->price,
            'shortDescription' => $this->short_description,
            'pricingType' => $this->pricing_type,
            'fixedPrice' => $this->fixed_price,
            'percentage' => $this->percentage,
            'coverageDetails' => is_string($this->coverage_details) ? json_decode($this->coverage_details) : $this->coverage_details,
            'label' => $this->label,
        ];
    }
}
