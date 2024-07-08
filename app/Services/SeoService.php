<?php

namespace App\Services;

use App\Models\Seo;

class SeoService
{
    public function reservedSlugs(): array
    {
        return Seo::query()
            ->select('trip', 'activity', 'destination', 'post_category', 'post', 'blog_page')
            ->where('agency_id', userAgency("id"))
            ->get()
            ->toArray();
    }
}