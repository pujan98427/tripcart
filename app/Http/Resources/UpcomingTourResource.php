<?php

namespace App\Http\Resources;

use App\Models\Booking;
use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpcomingTourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $trip = $this->trip;
        $defaultImage = $trip->defaultImage ?? null;
        $path = $defaultImage ? GalleryService::getFullStorageImagePath($defaultImage->image->full_path) : null;

        /**
         * Get total travelers and Lead Traveler
         */
        $totalTravellers = [];
        $travellers = [];
        $totalAmount = [];
        $tripId = $this->trip_id;
        $startDate = $this->starts_at;
        $bookings_data = Booking::with('leadTraveller')->withCount('travellers')->where('trip_id', $tripId)->where('starts_at', $startDate)->get();
        foreach ($bookings_data as $value) {
            $totalTravellers[] = $value->travellers_count;
            $travellers[] = [
                'booking_id' => $value->slug,
                'lead_traveller' => $value->leadTraveller,
                'travellers_count' => $value->travellers_count,
            ];
            $totalAmount[] = $value->amount;
        }

        return [
            'id'         => $this->slug,
            'booking_id' => $this->booking_id ?? $this->slug,
            'tour_title' => $this->trip->name,
            'date'       => [
                'date'      => $this->starts_at ? $this->starts_at->format('d') : null,
                'month'     => $this->starts_at ? $this->starts_at->format('M') : null,
                'time' => ($this->starts_at && $this->starts_at->format('H:i') !== '00:00')
                    ? $this->starts_at->format('h:i A')
                    : null,
            ],
            'starts_at'  => $this->starts_at->format('d M, Y'),
            'ends_at'    => $this->ends_at->format('d M, Y'),
            'image_path' => $path,
            'duration'   => $trip->duration_value_day,
            'duration_type' => $trip->duration_type,
            'hours'      => $trip->hours,
            'minutes'    => $trip->minutes,
            'total_travellers' => array_sum($totalTravellers),
            'travellers' => $travellers,
            'total_amount' => array_sum($totalAmount),
            'currency' => userAgency('currency')
        ];
    }
}
