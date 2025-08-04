<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\API\AccessCredentialRequest;
use App\Http\Resources\API\AccessCredentialResource;
use App\Models\AccessCredential;
use Exception;
use Illuminate\Support\Str;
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

    public function generateSecret()
    {
        $plainApiSecret = Str::random(config('api_integrations.max_api_secret_length', 32));
        return $this->successResponse($plainApiSecret, 'Secret generated successfully.');
    }

    public function generateApiKeyAndSecret()
    {
        $plainApiKey = Str::random(config('api_integrations.max_api_key_length', 32));
        $plainApiSecret = Str::random(config('api_integrations.max_api_secret_length', 32));
        return $this->successResponse(['api_key' => $plainApiKey, 'api_secret' => $plainApiSecret], 'API Key and Secret generated successfully.');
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

    public function store(AccessCredentialRequest $request)
    {
        try {
            $count = AccessCredential::where('agency_id', $this->userAgencyId())->count();
            if ($count >= config('api_integrations.max_api_keys')) {
                return $this->errorResponse(
                    'Maximum number of API keys reached.',
                    $this->errorCode(new Exception('Maximum number of API keys reached.'))
                );
            }
            $accessCredential = AccessCredential::create([
                'uuid' => Str::uuid(),
                'agency_id' => $this->userAgencyId(),
                'name' => $request->name,
                'access_type' => $request->access_type,
                'api_key' => encode($request->api_key),
                'api_secret' => encode($request->api_secret),
            ]);
            return $this->successResponse(
                new AccessCredentialResource($accessCredential),
                'Access credential created successfully.'
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                'Failed to create access credential.',
                $this->errorCode($e)
            );
        }
    }

    public function update(AccessCredentialRequest $request, $uuid)
    {
        try {
            $accessCredential = AccessCredential::where('uuid', $uuid)->first();
            if (!$accessCredential) {
                return $this->errorResponse(
                    'Access credential not found.',
                    $this->errorCode(new Exception('Access credential not found.'))
                );
            }
            $accessCredential->update([
                'name' => $request->name,
                'access_type' => $request->access_type,
                'api_key' => encode($request->api_key),
                'api_secret' => encode($request->api_secret),
            ]);
            return $this->successResponse(
                new AccessCredentialResource($accessCredential),
                'Access credential updated successfully.'
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                'Failed to update access credential.',
                $this->errorCode($e)
            );
        }
    }
}
