<?php

namespace App\Services\Customer;

use App\Models\Booking;
use App\Models\BookingTraveller;

class CustomerService extends BaseService
{
    /**
     * Get all bookings.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPaginate($perpage = 2)
    {
        return Booking::with(['trip', 'leadTraveller'])->paginate($perpage);
    }
    /**
     * Get all bookings.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return Booking::with(['trip', 'leadTraveller'])->get();
    }

    /**
     * Get a booking by ID.
     *
     * @param int $id
     * @return Booking|null
     */
    public function getById(int $id): ?Booking
    {
        return Booking::find($id);
    }

    /**
     * Delete a booking by ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete($code): bool
    {
        $bookingDetail = json_decode(base64_decode($code));
        $booking = Booking::find($bookingDetail->booking_id);
        if (!$booking) {
            return false;
        }
        BookingTraveller::where('booking_id', $bookingDetail->booking_id)->delete();
        return $booking->delete();
    }
}
