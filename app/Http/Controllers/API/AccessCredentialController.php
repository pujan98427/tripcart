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

    /**
     * Generate a random API secret.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateSecret()
    {
        $length = config('api_integrations.max_api_secret_length', 32);
        $plainApiSecret = Str::random($length);
        return $this->successResponse($plainApiSecret, 'Secret generated successfully.');
    }

    /**
     * Generate a random API key and secret.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateApiKeyAndSecret()
    {
        $keyLength = config('api_integrations.max_api_key_length', 32);
        $secretLength = config('api_integrations.max_api_secret_length', 32);

        $plainApiKey = Str::random($keyLength);
        $plainApiSecret = Str::random($secretLength);

        return $this->successResponse(
            [
                'api_key' => $plainApiKey,
                'api_secret' => $plainApiSecret
            ],
            'API Key and Secret generated successfully.'
        );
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

    /**
     * Store a new API access credential.
     *
     * @param AccessCredentialRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(AccessCredentialRequest $request)
    {
        try {
            $maxKeys = config('api_integrations.max_api_keys');
            $currentCount = AccessCredential::where('agency_id', $this->userAgencyId())->count();

            if ($currentCount >= $maxKeys) {
                $message = 'You have reached the maximum allowed number of API keys. Please delete an existing key before creating a new one.';
                return $this->errorResponse(
                    $message,
                    $this->errorCode(new Exception($message))
                );
            }

            $accessCredential = AccessCredential::create([
                'uuid' => Str::uuid(),
                'agency_id' => $this->userAgencyId(),
                'name' => $request->input('name'),
                'access_type' => $request->input('access_type'),
                'api_key' => encode($request->input('api_key')),
                'api_secret' => encode($request->input('api_secret')),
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

    /**
     * Update an existing API access credential.
     *
     * @param AccessCredentialRequest $request
     * @param string $uuid
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(AccessCredentialRequest $request, $uuid)
    {
        try {
            $accessCredential = AccessCredential::where('uuid', $uuid)->first();

            if (!$accessCredential) {
                $message = 'Access credential not found.';
                return $this->errorResponse(
                    $message,
                    $this->errorCode(new Exception($message))
                );
            }

            $accessCredential->update([
                'name' => $request->input('name'),
                'access_type' => $request->input('access_type'),
                'api_key' => encode($request->input('api_key')),
                'api_secret' => encode($request->input('api_secret')),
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
