<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PageSeoSettingType;
use App\Models\PageSocialSeoSetting;

class PageSocialSeoSettingRepository
{
    public function updateOrCreate($data): PageSocialSeoSetting
    {
        /** @var PageSocialSeoSetting $pageSocialSeoSetting */
        $pageSocialSeoSetting = PageSocialSeoSetting::query()->updateOrCreate(
            [
                'seoable_id' => $data['seoable_id'],
                'seoable_type' => $data['seoable_type'],
                'type' => $data['type']
            ],
            $data
        );

        return $pageSocialSeoSetting;
    }

    public function getSeoSetting(
        int $seoableId,
        PageSeoSettingType $seoableType,
        string $type
    ): PageSocialSeoSetting|null {
        /** @var PageSocialSeoSetting $pageSocialSeoSetting */
        $pageSocialSeoSetting = PageSocialSeoSetting::query()
            ->with(['galleries'])
            ->where([
                'seoable_id' => $seoableId,
                'seoable_type' => $seoableType,
                'type' => $type
            ])
            ->first();

        return $pageSocialSeoSetting;
    }
}
