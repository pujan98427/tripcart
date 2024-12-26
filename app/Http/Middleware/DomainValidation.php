<?php

namespace App\Http\Middleware;

use App\Models\Agency;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class DomainValidation
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $domain = domainName();
        if (isDevEnv()) {
            return agency()?$next($request):Redirect::to(env('APP_URL'));
        }
        $available_domains = [];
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
            return $next($request);
        }
        if(str_replace(array("http://", "https://"), "", hostOrigin()) == str_replace(array("http://", "https://"), "", env('APP_URL'))){
            return Redirect::to('/login');
        }
        abort(404);
    }
}
