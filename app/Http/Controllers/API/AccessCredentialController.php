<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\API\AccessCredentialRequest;
use App\Http\Resources\API\AccessCredentialResource;
use App\Models\AccessCredential;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Exception;

class AccessCredentialController extends BaseApiController
{
    /**
     * Get the available access type lists for API credentials.
     *
     * @return JsonResponse
     */
    public function accessTypeLists(): JsonResponse
    {
        try {
            return $this->successResponse([
                'max_keys' => config('api_integrations.max_api_keys', 5),
                'lists' => config('api_integrations.access_type_lists', []),
            ], 'Access type lists fetched successfully.');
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
     * @return JsonResponse
     */
    public function generateSecret(): JsonResponse
    {
        $length = config('api_integrations.max_api_secret_length', 32);
        $plainApiSecret = Str::random($length);

        return $this->successResponse($plainApiSecret, 'Secret generated successfully.');
    }

    /**
     * Generate a random API key and secret.
     *
     * @return JsonResponse
     */
    public function generateApiKeyAndSecret(): JsonResponse
    {
        $keyLength = config('api_integrations.max_api_key_length', 32);
        $secretLength = config('api_integrations.max_api_secret_length', 32);

        $plainApiKey = Str::random($keyLength);
        $plainApiSecret = Str::random($secretLength);

        return $this->successResponse(
            [
                'api_key' => $plainApiKey,
                'api_secret' => $plainApiSecret,
            ],
            'API Key and Secret generated successfully.'
        );
    }

    /**
     * List all API access credentials for the current agency.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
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
     * @return JsonResponse
     */
    public function store(AccessCredentialRequest $request): JsonResponse
    {
        try {
            $agency = userAgency();
            $agencyUsages = agencyUsages($agency->id);
            $maxKeys = config('api_integrations.max_api_keys');
            $currentCount = AccessCredential::where('agency_id', $this->userAgencyId())->count();
            if (!data_get($agencyUsages, 'access_credentials')) {
                return $this->errorResponse(
                    'API Keys feature is not available in your current plan.',
                    $this->errorCode(new Exception('Plan restriction'))
                );
            }
            if ($maxKeys !== null && $currentCount >= $maxKeys) {
                $message = 'You have reached the maximum allowed number of API keys. Please delete an existing key before creating a new one.';
                return $this->errorResponse(
                    $message,
                    $this->errorCode(new Exception($message))
                );
            }

            $accessCredential = AccessCredential::create([
                'uuid'        => Str::uuid(),
                'agency_id'   => $this->userAgencyId(),
                'name'        => $request->input('name'),
                'access_type' => $request->input('access_type'),
                'api_key'     => encode($request->input('api_key')),
                'api_secret'  => encode($request->input('api_secret')),
                'is_active'   => $request->input('is_active'),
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
     * @return JsonResponse
     */
    public function update(AccessCredentialRequest $request, string $uuid): JsonResponse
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
                'name'        => $request->input('name'),
                'access_type' => $request->input('access_type'),
                'api_key'     => encode($request->input('api_key')),
                'api_secret'  => encode($request->input('api_secret')),
                'is_active'   => $request->input('is_active'),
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

    /**
     * Delete an existing API access credential.
     *
     * @param string $uuid
     * @return JsonResponse
     */
    public function destroy(string $uuid): JsonResponse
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

            $accessCredential->delete();

            return $this->successResponse(
                null,
                'Access credential deleted successfully.'
            );
        } catch (Exception $e) {
            return $this->errorResponse(
                'Failed to delete access credential.',
                $this->errorCode($e)
            );
        }
    }

    public function changeStatus(string $uuid): JsonResponse
    {
        try {
            $accessCredential = AccessCredential::where('agency_id', $this->userAgencyId())
                ->where('uuid', $uuid)
                ->first();

            if (!$accessCredential) {
                return $this->errorResponse(
                    'Access credential not found.',
                    $this->errorCode(new \Exception('Access credential not found.'))
                );
            }

            $isActive = request()->has('is_active')
                ? filter_var(request()->get('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : !$accessCredential->is_active;

            $accessCredential->update(['is_active' => $isActive]);

            return $this->successResponse(
                new AccessCredentialResource($accessCredential),
                'Access credential status changed successfully.'
            );
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Failed to change access credential status.',
                $this->errorCode($e)
            );
        }
    }
}
