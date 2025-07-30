<?php

namespace App\Http\Middleware;

use App\Models\Webhooks\AccessCredential;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-Key');

        if (! $apiKey) {
            return response()->json([
                'error' => 'An API key is required to access this resource. Please provide a valid API key in the X-API-Key header.'
            ], 401);
        }

        $credential = AccessCredential::where('api_key', $apiKey)
            ->where('is_active', true)
            ->first();

        if (! $credential) {
            return response()->json([
                'error' => 'The API key you provided is invalid or has been deactivated. Please check your API key and try again.'
            ], 401);
        }

        // Optional: attach to request for downstream usage
        $request->merge(['access_credential' => $credential]);
        return $next($request);
    }
}
