<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\API\AccessCredentialResource;
use App\Models\AccessCredential;

class AccessCredentialController extends BaseApiController
{
    public function index()
    {
        $credentials = AccessCredential::where('agency_id', userAgency('id'))->select('uuid', 'name', 'access_type', 'api_key', 'api_secret', 'is_active')->get();
        return $this->successResponse(AccessCredentialResource::collection($credentials));
    }
}
