<?php

namespace App\Http\Middleware;

use App\Models\Agency;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route;

class SubdomainValidation
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $domain = domainName();
        $routeParameters = Route::current()->parameters();
        if (isset($routeParameters['slug']) && in_array($routeParameters['slug'], ['login', 'dashboard'])) {
            return Redirect::to('/trip/cart/'.$routeParameters['slug']);
        }
        if (isDevEnv()) {
            return agency()?$next($request):Redirect::to(env('APP_URL'));
        }
        $available_domains = [];
        if (Cache::has('available_domains')) {
            $available_domains = Cache::get('available_domains');
        }

        if (in_array($domain, $available_domains)) {
            return $next($request);
        } else {
            $agency = Agency::select('domain', 'custom_domain')->filterByDomain()->first();
            if ($agency) {
                if ($agency->domain && !empty($agency->domain)) {
                    array_push($available_domains, trim($agency->domain));
                }
                if ($agency->custom_domain && !empty($agency->custom_domain)) {
                    $protocols = array("http://", "https://");
                    $custom_domain = str_replace($protocols, "", $agency->custom_domain);
                    array_push($available_domains, trim($custom_domain));
                }
                Cache::put('available_domains', $available_domains);
                return $next($request);
            }
            if(str_replace(array("http://", "https://"), "", hostOrigin()) == str_replace(array("http://", "https://"), "", env('APP_URL'))){
                return Redirect::to('/trip/cart/login');
            }
            return Redirect::to(env('APP_URL'));
        }
    }
}
