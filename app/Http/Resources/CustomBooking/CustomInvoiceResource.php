<?php

namespace App\Http\Resources\CustomBooking;

use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomInvoiceResource extends JsonResource
{
    use AgencyHomePage;
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'payment_flag' => $this->payment_flag,
            'invoice_code' => $this->invoice_code,
            'title' => $this->title,
            'description' => is_string($this->description) ? json_decode($this->description): $this->description,
            'price' => $this->price,
            'lead_traveler' => new TravelerResource($this->whenLoaded('leadTraveler')),
            'general_traveler' => TravelerResource::collection($this->whenLoaded('generalTravelers')),
            'payment_link'=>trailSlash($this->useAgencyHomePage(userAgency())) . "payments/$this->payment_flag"
        ];
    }
}
