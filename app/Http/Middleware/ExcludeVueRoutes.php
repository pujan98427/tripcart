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
        $routerDir = base_path('resources/js/router');
        $routeFiles = File::allFiles($routerDir);
        $vueRoutes = [];

        foreach ($routeFiles as $file) {
            $filePath = $file->getRealPath();
            $fileContent = File::get($filePath);
            preg_match_all('/path: ["\']([^"\']+)["\']/', $fileContent, $matches);
            $routes = array_map(function ($route) {
                return ltrim($route, '/');
            }, $matches[1]);
            // Filter out routes containing ":"
            $routes = array_filter($routes, function ($route) {
                return strpos($route, ':') === false;
            });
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
