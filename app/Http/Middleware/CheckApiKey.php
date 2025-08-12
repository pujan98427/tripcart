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

        if (empty($apiKey) || empty($apiSecret)) {
            return response()->json([
                'error' => 'Authentication failed: Both API key and API secret are required in the request headers.'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $credential = AccessCredential::where([
                ['api_key', '=', encode($apiKey)],
                ['api_secret', '=', encode($apiSecret)],
                ['is_active', '=', true]
            ])->first();

        if (!$credential || empty($credential->agency_id)) {
            return response()->json([
                'error' => 'Authentication failed: Invalid API key/secret or access disabled.'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $agencyUsages = agencyUsages($credential->agency_id);
        if(isset($agencyUsages['access_credentials']) && !$agencyUsages['access_credentials']){
            return response()->json([
                'error' => 'Authentication failed: Access credentials expired.'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $request->attributes->set('agency_id', $credential->agency_id);
        $request->attributes->set('access_type', $credential->access_type);

        return $next($request);
    }
}
