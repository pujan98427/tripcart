<?php

namespace App\Traits;

use App\Models\Agency;

trait AgencyHomePage
{
    public function useAgencyHomePage(string $domain, ?Agency $agency = null): string
    {
        if (!$agency) {
            $agency = Agency::where('domain', $domain)->first();
        }

        if ($agency->has_custom_domain) {
            return $agency->custom_domain;
        }

        return route('agency.home', [
            'account' => $agency->domain
        ]);
    }
}
