<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\Agency;

class AgencyRepository
{
    public function findByDomain(string $domain): Agency
    {
        return Agency::whereDomain($domain)->first();
    }
}
