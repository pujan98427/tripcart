<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\File;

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
        $routeFiles = [
            'resources/js/router/routes.js',
            'resources/js/router/accountRoutes.js',
            'resources/js/router/tripRoutes.js',
        ];
        $vueRoutes = [];

        foreach ($routeFiles as $file) {
            $fileContent = File::get(base_path($file));
            preg_match_all('/path: ["\']([^"\']+)["\']/', $fileContent, $matches);
            $routes = array_map(function ($route) {
                return ltrim($route, '/');
            }, $matches[1]);
            $vueRoutes = array_merge($vueRoutes, $routes);
        }
        if (in_array($path, $vueRoutes)) {
            if (isDomain() || isDevEnv()) {
                return response()->view('app');
            }
            return Redirect::to('/');
        }
        return $next($request);
    }
}
