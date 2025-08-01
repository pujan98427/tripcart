<?php

namespace App\Http\Middleware;

use App\Models\AccessCredential;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-Key');
        $apiSecret = $request->header('X-API-Secret');

        if (!$apiKey || !$apiSecret) {
            return response()->json([
                'error' => 'Authentication failed: Please provide both your API key and API secret in the request headers.'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $credential = AccessCredential::query()
            ->where('api_key', $apiKey)
            ->where('api_secret', $apiSecret)
            ->where('is_active', true)
            ->first();

        if (!$credential) {
            return response()->json([
                'error' => 'Authentication failed: The API key or secret you provided is incorrect or your access has been disabled. Please check your credentials and try again.'
            ], Response::HTTP_UNAUTHORIZED);
        }

        // Optionally, you could set the credential globally or on the request for downstream use
        $request->attributes->set('access_credential', $credential);

        return $next($request);
    }
}
