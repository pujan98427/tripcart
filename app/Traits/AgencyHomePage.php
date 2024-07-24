<?php

namespace App\Traits;

use App\Models\Agency;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

trait AgencyHomePage
{
    /**
     * It gives the URI of an agency's main page. It also takes into
     * account whether to utilize a subdomain in local setup
     * and whether to start using the custom domain.
     *
     * @param Agency|null $agency
     * @return string
     */
    public function useAgencyHomePage(?Agency $agency = null): string
    {
        try {
            // If no agency is passed, retrieve the default agency
            $agency = $agency ?? agency();

            // If still no agency found, return an empty string
            if (!$agency) {
                return '';
            }

            // Return custom domain if agency has one
            if ($agency->has_custom_domain) {
                return $agency->custom_domain;
            }

            // Parse the subdomain hosting URL from configuration
            $subdomainHostingUrl = config('travel-sass.subdomain_hosting_url');
            $parsedUrl = parse_url($subdomainHostingUrl);

            // Validate that both 'scheme' and 'host' keys exist
            if (!isset($parsedUrl['scheme'], $parsedUrl['host'])) {
                Log::info("Invalid subdomain hosting URL: $subdomainHostingUrl");
                return '';
            }

            // Construct and return the full agency domain URL
            return sprintf('%s://%s.%s', $parsedUrl['scheme'], $agency->domain, $parsedUrl['host']);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return ''; // Return an empty string in case of an exception
        }
    }

    /**
     * It gives the URI of an agency's main page. It also takes into
     * account whether to utilize a subdomain in local setup
     * and whether to start using the custom domain.
     *
     * @param Agency|null $agency
     * @return string
     */
    public static function useStaticAgencyHomePage(?Agency $agency = null): string
    {
        $s = new static();

        return $s->useAgencyHomePage($agency);
    }
}
