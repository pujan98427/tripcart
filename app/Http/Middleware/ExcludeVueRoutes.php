<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Redirect;

class ExcludeVueRoutes
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();
        $vueRoutes = [
            'login',
            'register',
            'forget-password',
            'password-notification',
            'verify-email',
            'agency-info',
            'dashboard',
        ];
        if (in_array($path, $vueRoutes)) {
            if(isDomain() || isDevEnv()){
                return response()->view('app');
            }
            return Redirect::to('/');
        }
        return $next($request);
    }
}
