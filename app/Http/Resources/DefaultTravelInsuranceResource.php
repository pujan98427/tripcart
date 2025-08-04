<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DefaultTravelInsuranceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'settings' => [
                'slug' => null,
                'sectionTitle' => '',
                'description' => '',
                'travelInsuranceQuestion' => '',
                'yesLabel' => 'Yes',
                'noLabel' => 'No',
                'insurancePlansTitle' => 'Insurance Plans',
                'viewDetailsButtonLabel' => 'View Details',
                'displayPerDayPriceBreakdown' => false,
            ],
            'plans' => [],
            'pricingOptions' => [
                ['label' => 'Fixed Per Person', 'value' => 'fixed'],
                ['label' => 'Percentage of Trip Cost', 'value' => 'percentage'],
            ]
        ];
    }
}
