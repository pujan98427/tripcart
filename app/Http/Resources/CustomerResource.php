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
            'name' => $this->leadTraveller->honorific . " " . $this->leadTraveller->full_name,
            'email' => $this->leadTraveller->email,
            'trip' => $this->trip->name,
            'paid_amount' => $this->paid_amount,
            'date' => $this->created_at->format('M d, Y'),
        ];
    }
}
