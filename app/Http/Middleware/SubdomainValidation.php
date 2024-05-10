<?php

namespace App\Http\Middleware;

use App\Models\Agency;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class SubdomainValidation
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Cache::has('available_domains')) {
            $available_domains = Cache::get('available_domains');
        } else {
            $available_domains = Agency::pluck('domain')->toArray();
            Cache::put('available_domains', $available_domains);
        }
        if (Cache::has('available_custom_domains')) {
            $available_custom_domains = Cache::get('available_custom_domains');
        } else {
            $available_custom_domains = Agency::pluck('custom_domain')->toArray();
            Cache::put('available_custom_domains', $available_custom_domains);
        }
        $domain = $request->route('account');
        $custom_domain =$request->getHttpHost();
        if (in_array($domain, $available_domains) || in_array($custom_domain, $available_custom_domains)) {
            return $next($request);
        } else {
            return Redirect::to(env('APP_URL'));
        }
    }
}
