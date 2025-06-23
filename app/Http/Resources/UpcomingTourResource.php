<?php

namespace App\Http\Resources;

use App\Enums\PaymentStatusType;
use App\Models\Booking;
use App\Models\BookingDate;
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

        // Get booking date
        $bookingDate = $this->bookingDate;
        $date = $bookingDate->date;
        $time = $bookingDate->time;

        $bookingIds = BookingDate::where('date', $date)
        ->where('time', $time)
        ->whereHas('trip_date', function($query) use ($tripId) {
            $query->where('trip_id', $tripId);
        })
        ->pluck('booking_id')
        ->toArray();
        $booking_data = Booking::whereIn('id', $bookingIds)
            ->with(['leadTraveller', 'completedPayment'])
            ->withCount('travellers')
            ->whereHas('completedPayment', function ($q) {
                $q->where('status', PaymentStatusType::COMPLETED->value);
            })->get();

        foreach ($booking_data as $value) {
            $totalTravellers[] = count($value->travellers);
            $travellers[] = [
                'booking_id' => $value->slug,
                'lead_traveller' => $value->leadTraveller,
                'travellers_count' => count($value->travellers),
            ];
            $totalAmount[] = $value->amount;
        }

        return [
            'id'         => $this->slug,
            'booking_id' => $this->booking_id ?? $this->slug,
            'tour_title' => $this->trip->name,
            'date'       => [
                'date'      => $bookingDate->date ? \Carbon\Carbon::createFromFormat('Y-m-d', $bookingDate->date)->format('d') : null,
                'month'      => $bookingDate->date ? \Carbon\Carbon::createFromFormat('Y-m-d', $bookingDate->date)->format('M') : null,
                'time'      => $bookingDate->time ? \Carbon\Carbon::createFromFormat('H:i:s', $bookingDate->time)->format('h:i A') : null,
            ],
            'starts_at'  => $this->starts_at->format('d M, Y'),
            'ends_at'    => $this->ends_at->format('d M, Y'),
            'image_path' => $path,
            'duration'   => $trip->duration_value_day,
            'duration_type' => $trip->type,
            'hours'      => $trip->hours,
            'minutes'    => $trip->minutes,
            'total_travellers' => array_sum($totalTravellers),
            'travellers' => $travellers,
            'total_amount' => array_sum($totalAmount),
            'currency' => userAgency('currency')
        ];
    }
}
