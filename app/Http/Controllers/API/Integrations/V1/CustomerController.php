<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Resources\API\Integrations\V1\CustomerResource;
use App\Models\Client\ClientUser;

class CustomerController extends BaseApiController
{
    /**
     * Display a listing of the customers.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        $customers = ClientUser::with('clientUserAddress')->where('agency_id', $this->agencyId())->get();
        return $this->successResponse(CustomerResource::collection($customers));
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
