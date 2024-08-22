<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuestSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /**
         * Extract the host from the URL
         */
        $host = $request->getHost();
        $baseDomainLive = 'tripcart.site';
        $baseDomainStage = 'codewingproducts.com';

        /**
         * Check if the host is localhost or user is authenticated
         * If true, proceed with the request
         */
        if ($host == 'localhost' or $host == '127.0.0.1' or auth()->check()) {
            return $next($request);
        } else {

            /**
             * Check if the host is a subdomain of the base domain
             */

            if (($host !== $baseDomainLive && str_ends_with($host, '.' . $baseDomainLive)) or ($host !== $baseDomainStage && str_ends_with($host, '.' . $baseDomainStage))) {

                /**
                 * We're on a subdomain of tripcart.site
                 * Check if the guest is authenticated using a session ID
                 * Redirect to the password page if not authenticated
                 */
                if (!$request->session()->has('guest_session_id')) {
                    return redirect()->route('password.page')->with('subdomain', $host);
                }
            }
        }

        /**
         * If authenticated, proceed with the request
         */
        return $next($request);
    }
}
