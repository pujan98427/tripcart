<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
         * sessionId is the hash of the site_password
         * Set session id if request has a session ID and it matches the site password
         */
        if ($request->has('sessionId') && !in_array("payments", $request->segments())) {
            if (Hash::check(agency()->site_password, $request->get('sessionId'))) {
                session(['guest_session_id' => \Illuminate\Support\Str::uuid()->toString()]);
                if($request->has('agencyKey')){
                    session(['agencyKey' => $request->agencyKey]);
                }
                /**
                 * Remove Session ID from the URL
                 */
                $redirectUrl = $request->url();
                $queryParams = $request->query();
                unset($queryParams['sessionId']);
                if($request->has('agencyKey')){
                    unset($queryParams['agencyKey']);
                }
                $query = http_build_query($queryParams);
                return redirect()->to($redirectUrl . ($query ? '?' . $query : ''));
            }
        }
        /**
         * adminSessionId is the hash of the site_password for the admin
         * Set session id if request has a session ID and it matches the site password
         */
        if ($request->has('adminSessionId')) {
            if ($request->get('adminSessionId')=== sha1(agency()->site_password??"admin")) {
                session(['guest_session_id' => \Illuminate\Support\Str::uuid()->toString()]);
                /**
                 * Remove Session ID from the URL
                 */
                $redirectUrl = $request->url();
                $queryParams = $request->query();
                unset($queryParams['adminSessionId']);
                $query = http_build_query($queryParams);
                return redirect()->to($redirectUrl . ($query ? '?' . $query : ''));
            }
        }
        /**
         * Extract the host from the URL
         */
        $host = $request->getHost();
        $baseDomains = ['ontripcart.com', 'tripcart.site', 'codewingproducts.com', 'tripcart.test', 'tripcart.io', 'excurlo.site'];

        /**
         * Allow access for localhost or authenticated users
         */
        if (in_array($host, ['localhost', '127.0.0.1']) || auth()->check() || !env('SITE_PROTECT')) {
            return $next($request);
        }

        /**
         * Check if the host is a subdomain of the base domains
         */
        foreach ($baseDomains as $baseDomain) {
            if ($host !== $baseDomain && str_ends_with($host, '.' . $baseDomain)) {

                /**
                 * Redirect to password page if the guest is not authenticated using a session ID
                 */
                if (!$request->session()->has('guest_session_id')) {
                    return redirect()->route('password.page')->with('subdomain', $host);
                }

                /**
                 * No need to check further if a match is found
                 */
                break;
            }
        }

        /**
         * Proceed with the request if all checks are passed
         */
        return $next($request);
    }
}
