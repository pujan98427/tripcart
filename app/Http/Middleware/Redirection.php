<?php

namespace App\Http\Middleware;

use App\Models\Feature;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Redirection
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {       
        $requestUrl = request()->url();

        if (!str_ends_with($requestUrl, '/')) {
            $requestUrl .= '/';
        }
        $requestUrl = str_replace(array("http://", "https://"), "", $requestUrl);
        $feature = Feature::filterByAgency()
            ->whereHas('redirections', function ($query) use ($requestUrl) {
                $query->whereRaw("REPLACE(`from`, 'http://', '') = ?", [$requestUrl])
                    ->orWhereRaw("REPLACE(`from`, 'https://', '') = ?", [$requestUrl]);
            })
            ->with(['redirections' => function ($query) use ($requestUrl) {
                $query->whereRaw("REPLACE(`from`, 'http://', '') = ?", [$requestUrl])
                    ->orWhereRaw("REPLACE(`from`, 'https://', '') = ?", [$requestUrl]);
            }])
            ->first();

        if ($feature && $feature->is_redirection_enabled) {
            $redirectUrl = $feature->redirections[0]->to;
            $redirectType = $feature->redirections[0]->type;
            $redirectStatusCode = $redirectType ? json_decode($feature->redirections[0]->type)->value : 301;
            if ($redirectUrl && $redirectStatusCode) {
                // Add a cache-control header to ensure no caching of this redirect response
                $headers = [
                    'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                    'Pragma' => 'no-cache',
                    'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT',
                ];

                // Append a cache buster parameter to the redirect URL
                $cacheBuster = time(); // or use any unique identifier
                $redirectUrlWithCacheBuster = $this->add_url_query_params($redirectUrl, ['cb' => $cacheBuster]);

                return redirect($redirectUrlWithCacheBuster, $redirectStatusCode)->withHeaders($headers);
            }
        }

        return $next($request);

    }

    // Helper function to add query parameters to a URL
    function add_url_query_params($url, $params) {
        $query = http_build_query($params);
        return rtrim($url, '/') . (strpos($url, '?') === false ? '?' : '&') . $query;
    }

}
