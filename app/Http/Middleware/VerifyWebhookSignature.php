<?php

namespace App\Http\Middleware;

use App\Models\Webhooks\AccessCredential;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWebhookSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $signature = $request->header('X-TripCart-Signature');
        $agencyId = $request->header('X-Agency-ID');

        $credential = AccessCredential::where('agency_id', $agencyId)->first();

        if (! $credential) {
            return response()->json(['error' => 'Invalid agency ID'], 401);
        }

        $expectedSignature = hash_hmac('sha256', $request->getContent(), $credential->secret);

        if (! hash_equals($expectedSignature, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 403);
        }
        return $next($request);
    }
}
