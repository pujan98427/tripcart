<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PageSeoSettingType;
use App\Models\PageSeoSetting;

class PageSeoSettingRepository
{
    public function updateOrCreate($data): PageSeoSetting
    {
        /** @var PageSeoSetting $pageSeoSetting */
        $pageSeoSetting = PageSeoSetting::query()->updateOrCreate(
            ['seoable_id' => $data['seoable_id'], 'seoable_type' => $data['seoable_type']],
            $data
        );

        return $pageSeoSetting;
    }

    public function getSeoSetting(int $seoableId, PageSeoSettingType $seoableType): PageSeoSetting|null
    {
        /** @var PageSeoSetting $pageSeoSetting */
        $pageSeoSetting = PageSeoSetting::query()
            ->where([
                'seoable_id' => $seoableId,
                'seoable_type' => $seoableType,
            ])
            ->first();
        return $pageSeoSetting;
    }
}
