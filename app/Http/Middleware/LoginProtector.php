<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Redirect;

class LoginProtector
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (request()->path() == "login") {
            $protocols = array("http://", "https://");
            if (str_replace($protocols, "", env('APP_URL')) != str_replace($protocols, "", request()->getSchemeAndHttpHost())) {
                abort(404);
            }
        }
        return $next($request);
    }
}
