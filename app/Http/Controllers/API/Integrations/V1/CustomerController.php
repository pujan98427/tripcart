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
            ])->where('agency_id', $this->agencyId())
            ->when(request()->filled('key'), function ($query) {
                $key = request()->get('key');
                $query->where(function ($q) use ($key) {
                    $q->where('email', 'like', '%' . $key . '%')
                    ->orWhere('phone', 'like', '%' . $key . '%')
                    ->orWhere('name', 'like', '%' . $key . '%');
                });
            });
    }

    /**
     * Display a listing of the customers.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        if(!$this->hasAccessTo('customer.view_all')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $perPage = request()->get('per_page', 15);
        $customers = $this->customerQuery()->paginate($perPage);

        return $this->successResponse([
            'items' => CustomerResource::collection($customers->items()),
            'pagination' => [
                'current_page' => $customers->currentPage(),
                'last_page' => $customers->lastPage(),
                'per_page' => $customers->perPage(),
                'total' => $customers->total(),
                'from' => $customers->firstItem(),
                'to' => $customers->lastItem(),
            ],
        ]);
    }

    /**
     * Display the specified customer.
     *
     * @param  int|string  $email
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($email)
    {
        if(!$this->hasAccessTo('customer.view_one')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $customer = $this->customerQuery()->where('email', $email)->first();

        if (!$customer) {
            return $this->errorResponse('Customer not found.', 404);
        }

        return $this->successResponse(new CustomerResource($customer));
    }
}
