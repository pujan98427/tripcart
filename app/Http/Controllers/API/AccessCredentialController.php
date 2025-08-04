<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\API\AccessCredentialResource;
use App\Models\AccessCredential;
use Exception;

class AccessCredentialController extends BaseApiController
{
    /**
     * Retrieve the available access type lists for API credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function accessTypeLists()
    {
        try {
            $accessTypeLists = config('api_integrations.access_type_lists', []);
            return $this->successResponse($accessTypeLists, 'Access type lists fetched successfully.');
        } catch (Exception $e) {
            return $this->errorResponse(
                'Failed to fetch access type lists.',
                $this->errorCode($e)
            );
        }
    }

    /**
     * List all API access credentials for the current agency.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $credentials = AccessCredential::where('agency_id', $this->userAgencyId())
                ->select(['uuid', 'name', 'access_type', 'api_key', 'api_secret', 'is_active'])
                ->get();

            return $this->successResponse(
                AccessCredentialResource::collection($credentials),
                'Access credentials fetched successfully.'
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                'Failed to fetch access credentials.',
                $this->errorCode($e)
            );
        }
    }
}
