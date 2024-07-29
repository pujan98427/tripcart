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
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('get')) {
            $path = $request->path();
            if (!str_ends_with($path, '/')) {
                // Modify the request path
                $path .= '/';
                // Set the request URI to include the trailing slash
                $request->server->set('REQUEST_URI', '/' . $path);

                // Handle the query string if present
                if ($request->getQueryString()) {
                    $request->server->set('REQUEST_URI', '/' . $path . '?' . $request->getQueryString());
                }
            }
        }

        return $next($request);
    }
}
