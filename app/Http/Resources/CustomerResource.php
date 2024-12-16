<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'code' => base64_encode(json_encode([
                'booking_id' => $this->id,
                'trip_id' => $this->trip->id,
                'traveller_id' => optional($this->leadTraveller)->id,
            ])),
            'name' => optional($this->leadTraveller)->honorific . " " . optional($this->leadTraveller)->full_name,
            'email' => optional($this->leadTraveller)->email,
            'trip' => $this->trip->name,
            'paid_amount' => $this->paid_amount,
            'date' => $this->created_at->format('M d, Y'),
        ];
    }
}
