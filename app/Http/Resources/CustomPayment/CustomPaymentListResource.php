<?php

namespace App\Http\Resources\CustomPayment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomPaymentListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $travelers = count($this->bookingTravelers) > 0 ? $this->bookingTravelers : $this->invoiceTravelers;

        return [
            'payment_code' => $this->payment_code,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'traveler_details' => $travelers ? $travelers->map(function ($traveler) {
                return [
                    'name' => trim("{$traveler->honorific} {$traveler->first_name} {$traveler->last_name}"),
                    'email' => $traveler->email,
                    'notes' => $traveler->notes,
                ];
            }) : [],
            'payment_date' => $this->created_at->format('d M, Y'),
        ];
    }
}
