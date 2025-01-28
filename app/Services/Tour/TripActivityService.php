<?php

namespace App\Services\Tour;

use App\Http\Resources\SeoMapper;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\TripActivity;

class TripActivityService
{
    public function loadRelations(TripActivity $tripActivity): TripActivity
    {
        return $tripActivity->load([
            'trips' => function ($query) {
                $query->where('is_active', 1);
            },
            'galleries',
            "seoSetting", "seoSocialSetting.galleries"
        ]);
    }


    public function seoMetaHeader()
    {
        $seoMataHeaders = [];
        $seoMataHeader  = PageSeoSetting::filterByAgency()
            ->filterByActivity()
            ->whereNull('seoable_id')
            ->first() ?: new \stdClass();

        $socialSettings = PageSocialSeoSetting::with('galleries')
            ->filterByAgency()
            ->filterByActivity()
            ->whereNull('seoable_id')
            ->get();

        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }
}
