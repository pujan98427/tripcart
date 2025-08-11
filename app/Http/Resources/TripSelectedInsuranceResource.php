<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripSelectedInsuranceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'travelInsuranceId' => $this->travel_insurance_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'shortDescription' => $this->short_description,
            'pricingType' => $this->pricing_type,
            'price' => $this->price,
            'coverageDetails' => $this->coverage_details ? json_decode($this->coverage_details, true) : [],
            'label' => $this->label,
            'isDefault' => $this->is_default,
            'order' => $this->order,
        ];
    }
}
