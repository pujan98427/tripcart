<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TravelInsuranceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'settings' => [
                'id' => $this->id,
                'slug' => $this->slug,
                'sectionTitle' => $this->section_title,
                'description' => is_string($this->description) ? json_decode($this->description) : $this->description,
                'travelInsuranceQuestion' => $this->question,
                'yesLabel' => $this->yes_label,
                'noLabel' => $this->no_label,
                'insurancePlansTitle' => $this->insurance_plans_title,
                'viewDetailsButtonLabel' => $this->view_details_button_label,
                'displayPerDayPriceBreakdown' => $this->display_per_day_price_breakdown,
            ],
            'plans' => TravelInsurancePlanResource::collection($this->whenLoaded('plans')),
            'pricingOptions' => [
                ['label' => 'Fixed Per Person', 'value' => 'fixed'],
                ['label' => 'Percentage of Tour Cost', 'value' => 'percentage'],
            ]
        ];
    }
}
