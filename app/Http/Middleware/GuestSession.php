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
         * If agency has site password, then check for session ID else proceed with the request
         */
        $agency = agency();
        if ($request->has('sessionId') && !in_array("payments", $request->segments())) {
            try {
                if (Hash::check($agency->site_password, $request->get('sessionId'))) {
                    session(['guest_session_id' => \Illuminate\Support\Str::uuid()->toString()]);
                    if ($request->has('agencyKey')) {
                        session(['agencyKey' => $request->agencyKey]);
                    }
                    /**
                     * Remove Session ID from the URL
                     */
                    $redirectUrl = $request->url();
                    $queryParams = $request->query();
                    unset($queryParams['sessionId']);
                    if ($request->has('agencyKey')) {
                        unset($queryParams['agencyKey']);
                    }
                    $query = http_build_query($queryParams);
                    return redirect()->to($redirectUrl . ($query ? '?' . $query : ''));
                }
            } catch (\Exception $e) {
                return redirect()->route('password.page');
            }
        }


        /**
         * adminSessionId is the hash of the site_password for the admin
         * Set session id if request has a session ID and it matches the site password
         */
        if ($request->has('adminSessionId')) {
            if ($request->get('adminSessionId') === sha1(agency()->site_password ?? "admin")) {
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
         * Check if the host is a subdomain of the base domains
         * Redirect to password page if agency does not have custom domain and the guest is not authenticated using a session ID
         */
        $host = $request->getHost();
        $baseDomains = ['ontripcart.com', 'tripcart.site', 'codewingproducts.com', 'tripcart.test', 'tripcart.io', 'excurlo.site', 'himalaya.tripcart.test'];

        /**
         * Allow access for localhost or authenticated users
         */
        if ($agency->has_site_password) {
            if (!in_array($host, ['localhost', '127.0.0.1']) && !auth()->check() && env('SITE_PROTECT')) {
                foreach ($baseDomains as $baseDomain) {
                    if ($host !== $baseDomain && str_ends_with($host, '.' . $baseDomain)) {
                        if (!$request->session()->has('guest_session_id')) {
                            return redirect()->route('password.page')->with('subdomain', $host);
                        }
                        break;
                    }
                }
            }
        }

        /**
         * Proceed with the request if all checks are passed
         */
        return $next($request);
    }
}
