<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\Agency;

class AgencyRepository
{
    public function findByDomain(): Agency
    {
        return auth()->check() ? userAgency() : agency();
    }
}
