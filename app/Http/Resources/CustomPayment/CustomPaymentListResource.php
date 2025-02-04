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
        $traveler = $this->bookingTraveler ?? $this->invoiceTraveler;

        return [
            'payment_code' => $this->payment_code,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'traveler' => $traveler ? [
                'name' => trim("{$traveler->honorific} {$traveler->first_name} {$traveler->last_name}"),
                'email' => $traveler->email,
                'phone_number' => $traveler->phone_number,
            ] : [],
            'payment_date' => $this->created_at->format('d M, Y'),
        ];
    }
}
