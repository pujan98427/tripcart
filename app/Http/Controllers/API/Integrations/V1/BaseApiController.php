<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

abstract class BaseApiController extends Controller
{
    /**
     * Get the agency ID associated with the current request.
     *
     * @return int|string|null
     */
    protected function agencyId(): int|string|null
    {
        return request()->attributes->get('agency_id');
    }

    /**
     * Get the access type associated with the current request.
     *
     * @return array|null
     */
    protected function accessType(): array|null
    {
        return request()->attributes->get('access_type');
    }

    protected function hasAccessTo(string $accessType): bool
    {
        return in_array($accessType, $this->accessType());
    }

    /**
     * Return a standardized success JSON response.
     *
     * @param  mixed   $data
     * @param  string  $message
     * @param  int     $code
     * @return \Illuminate\Http\JsonResponse
     */
    protected function successResponse(mixed $data = [], string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    /**
     * Return a standardized error JSON response.
     *
     * @param  string  $message
     * @param  int     $code
     * @param  mixed   $errors
     * @return \Illuminate\Http\JsonResponse
     */
    protected function errorResponse(string $message = 'Error', int $code = 400, mixed $errors = []): JsonResponse
    {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }

    /**
     * Return a standardized validation error JSON response.
     *
     * @param  mixed   $errors
     * @param  string  $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function validationErrorResponse(mixed $errors, string $message = 'Validation Error'): JsonResponse
    {
        return $this->errorResponse($message, 422, $errors);
    }
}
