<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddTrailingSlashMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if ($request->isMethod('get')) {
        //     $url = $request->getUri();
        //     if (!str_ends_with($url, '/')) {
        //         $redirectUrl = $url . '/';
        //         return redirect($redirectUrl, 301);
        //     }
        // }
        return $next($request);
    }
}
