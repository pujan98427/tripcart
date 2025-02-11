<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Redirect to `client.account` route if the guard is 'client'
        if ($request->routeIs('client.*')) {
            return route('client.account');
        }
        return $request->expectsJson() ? null : url('/login');
    }
}
