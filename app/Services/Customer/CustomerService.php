<?php

namespace App\Services\Customer;

use App\Models\Booking;

class CustomerService extends BaseService
{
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
    public function delete(int $id): bool
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return false;
        }

        return $booking->delete();
    }
}
