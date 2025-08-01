<?php

namespace App\Http\Resources\API\Integrations\V1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array for API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $address = $this->clientUserAddress;

        return [
            'full_name'      => $this->name,
            'email'          => $this->email,
            'email_verified' => (bool) $this->email_verified_at,
            'phone_number'   => $this->phone,
            'avatar_url'     => $this->avatar,
            'active'         => (bool) $this->is_active,
            'last_login_at'  => $this->last_login_at,
            'address'        => $address ? [
                'company_name'    => $address->company_name,
                'billing_name'    => $address->billing_name,
                'billing_address' => $address->billing_address,
                'city'            => $address->city,
                'postal_code'     => $address->zip_postal,
                'tax_vat_number'  => $address->tax_vat_no,
                'country'         => optional($address->country)->name,
            ] : null,
            'booked_trips'   => $this->getBookedTrips(),
        ];
    }

    /**
     * Get the formatted booked trips for the customer.
     *
     * @return array
     */
    protected function getBookedTrips(): array
    {
        $bookingTraveller = $this->bookingTraveller;
        if (!$bookingTraveller || !$bookingTraveller->bookings) {
            return [];
        }

        return $bookingTraveller->bookings->map(function ($booking) {
            return [
                'traveler_count'  => $booking->traveler_size,
                'subtotal_amount' => $booking->subtotal,
                'discount_amount' => $booking->discount,
                'coupon_discount' => $booking->coupon_discount,
                'total_amount'    => $booking->amount,
                'booking_fee'     => $booking->booking_fee,
                'paid_amount'     => $booking->paid_amount,
                'start_date'      => $this->formatDate($booking->starts_at),
                'end_date'        => $this->formatDate($booking->ends_at),
                'customer_note'   => $booking->customer_note,
                'trip_type'       => optional($booking->trip)->type,
                'trip_name'       => optional($booking->trip)->name,
            ];
        })->values()->all();
    }

    /**
     * Format the date to Y-m-d or return null.
     *
     * @param mixed $date
     * @return string|null
     */
    protected function formatDate($date): ?string
    {
        if (empty($date)) {
            return null;
        }
        return Carbon::parse($date)->format('Y-m-d');
    }
}