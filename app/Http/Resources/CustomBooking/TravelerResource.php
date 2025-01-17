<?php

namespace App\Http\Resources\CustomBooking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TravelerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name.$this->last_name,
            'email' => $this->email,
            'notes' => $this->notes,
            'is_lead_traveler' => (bool)$this->is_lead_traveler,
            'dob' => [
                'day'   => $this->dob?$this->dob->format('d'):null,
                'month' => $this->dob?$this->dob->format('m'):null,
                'year'  => $this->dob?$this->dob->format('Y'):null,
            ],
        ];
    }
}
