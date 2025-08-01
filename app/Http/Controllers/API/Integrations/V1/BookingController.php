<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Resources\API\Integrations\V1\BookingResource;
use App\Models\Booking;

class BookingController extends BaseApiController
{
    /**
     * Prepare the base query for bookings with required relationships and fields.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function bookingQuery()
    {
        return Booking::with([
                'travellers:id,booking_id,full_name,email,phone,dob,nationality',
                'trip:id,type,name',
                'payments:id,booking_id,amount,status'
            ])
            ->select([
                'id',
                'slug',
                'subtotal',
                'discount',
                'coupon_discount',
                'amount',
                'booking_fee',
                'paid_amount',
                'customer_note',
                'trip_id',
                'agency_id',
                'starts_at',
                'ends_at'
            ])
            ->where('agency_id', $this->agencyId());
    }

    /**
     * List all bookings for the current agency.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        if(request()->has('code')){
            return $this->show(request()->get('code'));
        }
        $bookings = $this->bookingQuery()->get();
        return $this->successResponse(BookingResource::collection($bookings));
    }

    /**
     * Show a single booking by code for the current agency.
     *
     * @param string $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($code)
    {
        $booking = $this->bookingQuery()
            ->where('slug', $code)
            ->first();

        if (!$booking) {
            return $this->errorResponse('Booking not found', 404);
        }

        return $this->successResponse(new BookingResource($booking));
    }
}
