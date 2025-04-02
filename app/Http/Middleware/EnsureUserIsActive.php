<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            if ($request->bearerToken()) {
                $user?->currentAccessToken()?->delete();
            }
            Auth::guard('web')->logout();
            throw ValidationException::withMessages([
                'email' => ['Your account is disabled. Please contact support.']
            ]);
        }
        return $next($request);
    }
}
