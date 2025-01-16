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
        $tripId = $this->trip_id;
        $startDate = $this->starts_at;
        $bookings_data = Booking::with('leadTraveller')->withCount('travellers')->where('trip_id', $tripId)->where('starts_at', $startDate)->get();
        // $totalTravellers = $bookings_data->sum('travellers_count');
        foreach ($bookings_data as $value) {
            $totalTravellers[] = $value->travellers_count;
            $leadTravellers[] = $value->lead_traveller;
        }
        // $totalTravellers = 

        return [
            'id'         => $this->slug,
            'booking_id' => $this->booking_id ?? $this->slug,
            'tour_title' => $this->trip->name,
            'date'       => [
                'date'      => $this->starts_at->format('d'),
                'month'     => $this->starts_at->format('M'),
            ],
            'starts_at'  => $this->starts_at->format('d M, Y'),
            'ends_at'    => $this->ends_at->format('d M, Y'),
            'image_path' => $path,
            'duration'   => $trip->duration_value_day,
            'duration_type' => $trip->duration_type,
            'hours'      => $trip->hours,
            'minutes'    => $trip->minutes,
            'bookings_data' => $bookings_data,
            'total_travellers' => array_sum($totalTravellers),
            'lead_travellers' => $leadTravellers
        ];
    }
}
