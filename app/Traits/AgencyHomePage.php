<?php

namespace App\Traits;

use App\Models\Agency;
use Illuminate\Support\Facades\App;

trait AgencyHomePage
{
    /**
     * It gives the URI of an agency's main page. It also takes into
     * account whether to utilize a subdomain in local setup
     * and whether to start using the custom domain.
     *
     * @param string $domain
     * @param Agency|null $agency
     * @return string
     */
    public function useAgencyHomePage(string $domain, ?Agency $agency = null): string
    {
        if (!$agency) {
            $agency = Agency::where('domain', $domain)->first();
        }

        if (!$agency) {
            return '';
        }

        if ($agency->has_custom_domain) {
            return $agency->custom_domain;
        }

        if (App::environment('production')) {
            $parseURL = parse_url(config('travel-sass.subdomain_hosting_url'));

            return $parseURL['scheme'] . '://' . $agency->domain . '.' . $parseURL['host'];
        }

        if (config('travel-sass.use_local_subdomain')) {
            $parseURL = parse_url(config('travel-sass.subdomain_hosting_url'));

            $uri = $parseURL['scheme'] . '://' . $agency->domain . '.' . $parseURL['host'];

            if (array_key_exists('port', $parseURL)) {
                $uri .= ':' . $parseURL['port'];
            }

            return $uri;
        }

        return route('agency.home', [
            'account' => $agency->domain
        ]);
    }

    /**
     * It gives the URI of an agency's main page. It also takes into
     * account whether to utilize a subdomain in local setup
     * and whether to start using the custom domain.
     *
     * @param string $domain
     * @param Agency|null $agency
     * @return string
     */
    public static function useStaticAgencyHomePage(string $domain, ?Agency $agency = null): string
    {
        $s = new static();

        return $s->useAgencyHomePage($domain, $agency);
    }
}
