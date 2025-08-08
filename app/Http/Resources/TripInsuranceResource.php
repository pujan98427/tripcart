<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripInsuranceResource extends JsonResource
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
            'insuranceMandatory' => $this->mandatory_insurance ?? false,
            'insuranceType' => $this->insurance_type ?? 'predefined',
            'selectedInsurances' => TripSelectedInsuranceResource::collection($this->whenLoaded('selectedTravelInsurance')),
            'affiliateLinks' => TripAffiliateInsuranceResource::collection($this->whenLoaded('affiliateInsuranceLinks')),
        ];
    }
}
