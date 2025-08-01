<?php

namespace App\Http\Controllers\API\Integrations\V1;

class CustomerController extends BaseApiController
{
    /**
     * Display a listing of the customers.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        return $this->successResponse([
            'message'   => 'Customers fetched successfully',
            'agency_id' => $this->agencyId(),
        ]);
    }

    /**
     * Display the specified customer.
     *
     * @param  int|string  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        return $this->successResponse([
            'message'   => 'Hello, world!',
            'customer_id' => $id,
            'agency_id' => $this->agencyId(),
        ]);
    }
}
