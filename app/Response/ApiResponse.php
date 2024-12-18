<?php

namespace App\Response;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ApiResponse
{
    /**
     * Generate a successful JSON response.
     *
     * @param array|Collection|null $data The data to be included in the response.
     * @param string|null $message The message to be included in the response.
     * @param int $statusCode The HTTP status code of the response.
     * @return JsonResponse
     */
    public static function success(
        array|Collection|null $data = [],
        string $message = null,
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Generate a successful JSON response.
     *
     * @param object|array $data The data to be included in the response.
     * @param string|null $message The message to be included in the response.
     * @param int $statusCode The HTTP status code of the response.
     * @return JsonResponse
     */
    public static function successObject(
        $data,
        string $message = null,
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Generate an error JSON response.
     *
     * @param array $data The data to be included in the response.
     * @param string|null $message The message to be included in the response.
     * @param int $statusCode The HTTP status code of the response.
     * @return JsonResponse
     */
    public static function error(
        array $data = [],
        string $message = null,
        int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR
    ): JsonResponse {
        return response()->json([
            'status' => 'error',
            'data' => $data,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Generate a JSON response with no content.
     *
     * @param int $statusCode The HTTP status code of the response.
     * @return JsonResponse
     */
    public static function noContent(int $statusCode = Response::HTTP_NO_CONTENT): JsonResponse
    {
        return response()->json([], $statusCode);
    }

    /**
     * Generate a created JSON response.
     *
     * @param string|null $message
     * @param int $statusCode
     * @return JsonResponse
     */
    public static function created(string $message = null, int $statusCode = Response::HTTP_CREATED): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message
        ], $statusCode);
    }
}
