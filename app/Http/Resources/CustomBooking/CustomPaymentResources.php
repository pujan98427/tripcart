<?php

namespace App\Http\Resources\CustomBooking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomPaymentResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $trip = null;
        if ($this->booking) {
            $trip = $this->booking->trip;
        }

        return [
            'payment_flag' => $this->payment_flag,
            'payment_code' => $this->payment_code,
            'title' => $this->title,
            'currency' => $this->currency,
            'amount' => $this->amount,
            'status' => $this->status,
            'booking' => $this->booking ? [
                'booking_code' => $this->booking->booking_code,
                'booking_id' => $this->booking->booking_id,
                'title' => $trip ? $trip->name : null,
                'description' => $this->booking->description,
                'start_at' => $this->booking->start_at,
                'end_at' => $this->booking->end_at,
                'end_at' => $this->booking->end_at,
                'time' => $this->booking->time,
                'max_travelers' => $this->booking->max_travelers,
                'current_travelers' => $this->booking->current_travelers,
                'payment_type' => $this->booking->payment_type,
                'price' => $this->booking->price,
                'lead_traveler' => $this->booking->leadTraveler ? [
                    'name' => $this->booking->leadTraveler->first_name . " " . $this->booking->leadTraveler->last_name,
                    'email' => $this->booking->leadTraveler->email
                ] : null,
            ] : null,
            'invoice' => $this->invoice ? [
                'lead_traveler' => $this->invoice->leadTraveler ? [
                    'name' => $this->invoice->leadTraveler->first_name . " " . $this->invoice->leadTraveler->last_name,
                    'email' => $this->invoice->leadTraveler->email
                ] : null,
            ] : null,
            'created_at' => $this->created_at->format('d M, Y'),
            'updated_at' => $this->updated_at->format('d M, y'),
        ];
    }
}
