<?php

namespace App\Services\Customer;

use App\Models\Booking;
use App\Models\BookingTraveller;
use Illuminate\Support\Facades\DB;

class CustomerService extends BaseService
{
    /**
     * Get all bookings.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPaginate($perpage = 10)
    {
        $agency = userAgency();
        $searchkey = request()->has('searchKey') ? request('searchKey') : '';
        $query = Booking::whereAgencyId($agency->id)->with(['trip', 'leadTraveller']);
        if (!empty($searchkey)) {
            $query->where(function ($q) use ($searchkey) {
                $q->whereHas('leadTraveller', function ($q1) use ($searchkey) {
                    $q1->where(DB::raw("CONCAT(honorific, ' ', full_name)"), 'like', '%' . $searchkey . '%');
                })
                    ->orWhereHas('leadTraveller', function ($q2) use ($searchkey) {
                        $q2->where('email', 'like', "$searchkey");
                    })
                    ->orWhereHas('trip', function ($q3) use ($searchkey) {
                        $q3->where('name', 'like', '%' . $searchkey . '%');
                    });
            });
        }
        return $query->paginate($perpage);
    }
    /**
     * Get all bookings.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        $agency = userAgency();
        return Booking::whereAgencyId($agency->id)->with(['trip', 'leadTraveller'])->get();
    }

    /**
     * Get a booking by ID.
     *
     * @param int $id
     * @return Booking|null
     */
    public function getById(int $id): ?Booking
    {
        $agency = userAgency();
        return Booking::whereAgencyId($agency->id)->find($id);
    }

    /**
     * Delete a booking by ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete($code): bool
    {
        $agency = userAgency();
        $bookingDetail = json_decode(base64_decode($code));
        $booking = Booking::whereAgencyId($agency->id)->find($bookingDetail->booking_id);
        if (!$booking) {
            return false;
        }
        BookingTraveller::where('booking_id', $bookingDetail->booking_id)->delete();
        return $booking->delete();
    }

    /**
     * Delete a booking by IDs.
     *
     * @param int $id
     * @return bool
     */
    public function multiDestroy($codes): bool
    {
        $status = false;
        $agency = userAgency();
        foreach ($codes as $code) {
            $bookingDetail = json_decode(base64_decode($code));
            $booking = Booking::whereAgencyId($agency->id)->find($bookingDetail->booking_id);
            if (!$booking) {
                $status = false;
            }
            BookingTraveller::where('booking_id', $bookingDetail->booking_id)->delete();
            $booking->delete();
            $status = true;
        }
        return $status;
    }
}
