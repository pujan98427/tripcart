<?php

namespace App\Http\Resources\CustomBooking;

use App\Traits\AgencyHomePage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomBookingResource extends JsonResource
{
    use AgencyHomePage;
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $trip = [];
        if ($this->trip) {
            $trip = [
                'name' => $this->trip->name,
                'slug' => $this->trip->slug,
            ];
        }
        return [
            'payment_flag' => $this->payment_flag,
            'booking_code' => $this->booking_code,
            'booking_id' => $this->booking_id,
            'title' => $this->title,
            'trip' => $trip,
            'description' => is_string($this->description) ? json_decode($this->description) : $this->description,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
            'duration' => Carbon::parse($this->end_at)->diffInDays(Carbon::parse($this->start_at)),
            'time' => $this->time,
            'max_travelers' => $this->max_travelers,
            'current_travelers' => $this->current_travelers,
            'isCompleted' => $this->max_travelers === $this->current_travelers,
            'payment_type' => $this->payment_type,
            'price' => $this->price,
            'lead_traveler' => new TravelerResource($this->whenLoaded('leadTraveler')),
            'payment_link' => trailSlash($this->useAgencyHomePage(userAgency())) . "payments/$this->payment_flag",
            'admin_notes' => $this->admin_notes,
            'currency' => agency('currency'),
        ];
    }
}
