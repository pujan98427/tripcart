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
            if(!$this->hasAccessTo('booking.view_one')){
                return $this->errorResponse('You are not authorized to access this resource.', 403);
            }
            return $this->show(request()->get('code'));
        }
        if(!$this->hasAccessTo('booking.view_all')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $perPage = request()->get('per_page', 15);
        $bookings = $this->bookingQuery()->paginate($perPage);

        return $this->successResponse([
            'items' => BookingResource::collection($bookings->items()),
            'pagination' => [
                'current_page' => $bookings->currentPage(),
                'last_page' => $bookings->lastPage(),
                'per_page' => $bookings->perPage(),
                'total' => $bookings->total(),
                'from' => $bookings->firstItem(),
                'to' => $bookings->lastItem(),
            ],
        ]);
    }

    /**
     * Show a single booking by code for the current agency.
     *
     * @param string $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($code)
    {
        if(!$this->hasAccessTo('booking.view_one')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $booking = $this->bookingQuery()
            ->where('slug', $code)
            ->first();

        if (!$booking) {
            return $this->errorResponse('Booking not found', 404);
        }

        return $this->successResponse(new BookingResource($booking));
    }
}
