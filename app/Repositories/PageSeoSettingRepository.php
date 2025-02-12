<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\PageSeoSettingType;
use App\Models\PageSeoSetting;

class PageSeoSettingRepository
{
    public function updateOrCreate($data): PageSeoSetting
    {
        $data["seoable_id"] = $data["seoable_id"] ?: null;
        $data["agency_id"] = $data["agency_id"] ?: null;
        /** @var PageSeoSetting $pageSeoSetting */
        $pageSeoSetting = PageSeoSetting::query()->updateOrCreate(
            [
                'seoable_id'   => $data['seoable_id'],
                'agency_id'    => $data['agency_id'],
                'seoable_type' => $data['seoable_type']
            ],
            $data
        );

        return $pageSeoSetting;
    }

    public function getSeoSetting(int $seoableId, PageSeoSettingType $seoableType, int $agencyId): PageSeoSetting|null
    {
        /** @var PageSeoSetting $pageSeoSetting */
        if ($seoableId != 0) {
            $pageSeoSetting = PageSeoSetting::query()
                ->where([
                    'seoable_id'   => $seoableId,
                    'seoable_type' => $seoableType,
                ])
                ->first();
        } else {
            $pageSeoSetting = PageSeoSetting::query()
                ->where([
                    'seoable_id' => null,
                    'agency_id'    => $agencyId,
                    'seoable_type' => $seoableType,
                ])
                ->first();
        }
        return $pageSeoSetting;
    }


    /**
     * @param int $seoableId
     * @param PageSeoSettingType $seoableType
     * returns the generic seo setting like destination and activity listing page
     * @return PageSeoSetting|null
     */
    public function getGenericSeoSetting(int $agencyId, PageSeoSettingType $seoableType): PageSeoSetting|null
    {
        /** @var PageSeoSetting $pageSeoSetting */
        $pageSeoSetting = PageSeoSetting::query()
            ->where([
                'agency_id'    => $agencyId,
                'seoable_type' => $seoableType,
            ])
            ->first();
        return $pageSeoSetting;
    }
}
