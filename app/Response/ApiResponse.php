<?php

namespace App\Response;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Generate a successful JSON response.
     *
     * @param  array  $data  The data to be included in the response.
     * @param  string|null  $message  The message to be included in the response.
     * @param  int  $statusCode  The HTTP status code of the response.
     * @return JsonResponse
     */
    public static function success(array $data = [], string $message = null, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Generate an error JSON response.
     *
     * @param  array  $data  The data to be included in the response.
     * @param  string|null  $message  The message to be included in the response.
     * @param  int  $statusCode  The HTTP status code of the response.
     * @return JsonResponse
     */
    public static function error(array $data = [], string $message = null, int $statusCode = 404): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'data' => $data,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Generate a JSON response with no content.
     *
     * @param  int  $statusCode  The HTTP status code of the response.
     * @return JsonResponse
     */
    public static function noContent(int $statusCode = 204): JsonResponse
    {
        return response()->json([], $statusCode);
    }
}
