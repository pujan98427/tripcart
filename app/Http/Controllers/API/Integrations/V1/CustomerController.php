<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Resources\API\Integrations\V1\CustomerResource;
use App\Models\Client\ClientUser;

class CustomerController extends BaseApiController
{
    /**
     * Get the base query for customers with all necessary relationships.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function customerQuery()
    {
        return ClientUser::with([
            'clientUserAddress',
            'bookingTraveller.bookings' => function ($query) {
                $query->where('agency_id', $this->agencyId())
                      ->select([
                          'id',
                          'booking_id',
                          'agency_id',
                          'traveler_size',
                          'subtotal',
                          'discount',
                          'coupon_discount',
                          'amount',
                          'booking_fee',
                          'paid_amount',
                          'starts_at',
                          'ends_at',
                          'customer_note',
                          'trip_id'
                      ])
                      ->with(['trip:id,type,name']);
            }
        ])->where('agency_id', $this->agencyId());
    }

    /**
     * Display a listing of the customers.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        if(request()->has('email')){
            return $this->show(request()->get('email'));
        }
        $customers = $this->customerQuery()->get();

        return $this->successResponse(CustomerResource::collection($customers));
    }

    /**
     * Display the specified customer.
     *
     * @param  int|string  $email
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($email)
    {
        $customer = $this->customerQuery()->where('email', $email)->first();

        if (!$customer) {
            return $this->errorResponse('Customer not found.', 404);
        }

        return $this->successResponse(new CustomerResource($customer));
    }
}
