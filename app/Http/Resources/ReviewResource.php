<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'agency_id' => $this->agency_id,
            'user_id' => $this->user_id,
            'review_label' => $this->review_label,
            'rapid_api_key' => $this->rapid_api_key,
            'show_tripadvisor_review' => $this->show_tripadvisor_review,
            'tripadvisor_business_url' => $this->tripadvisor_business_url,
            'show_google_review' => $this->show_google_review,
            'google_place_id' => $this->google_place_id,
            'show_trustpilot_review' => $this->show_trustpilot_review,
            'trustpilot_business_url' => $this->trustpilot_business_url,
        ];
    }
}
