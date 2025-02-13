<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\PageSeoSettingType;
use App\Models\PageSocialSeoSetting;

class PageSocialSeoSettingRepository
{
    public function updateOrCreate($data): PageSocialSeoSetting
    {
        $data["seoable_id"] = $data["seoable_id"] ?: null;
        $data["agency_id"] = $data["agency_id"]?: null;
        /** @var PageSocialSeoSetting $pageSocialSeoSetting */
        $pageSocialSeoSetting = PageSocialSeoSetting::query()->updateOrCreate(
            [
                'seoable_id'   => $data['seoable_id'],
                'agency_id'    => $data['agency_id'],
                'seoable_type' => $data['seoable_type'],
                'type'         => $data['type']
            ],
            $data
        );

        return $pageSocialSeoSetting;
    }

    public function getSeoSetting(
        int                $seoableId,
        int                $agencyId,
        PageSeoSettingType $seoableType,
        string             $type
    ): PageSocialSeoSetting|null
    {
        /** @var PageSocialSeoSetting $pageSocialSeoSetting */
        if ($seoableId != 0) {
            $pageSocialSeoSetting = PageSocialSeoSetting::query()
                ->with(['galleries'])
                ->where([
                    'seoable_id'   => $seoableId,
                    'seoable_type' => $seoableType,
                    'type'         => $type
                ])
                ->first();
        } else {
            $pageSocialSeoSetting = PageSocialSeoSetting::query()
                ->with(['galleries'])
                ->where([
                    'agency_id'    => $agencyId,
                    'seoable_id' => null,
                    'seoable_type' => $seoableType,
                    'type'         => $type
                ])
                ->first();
        }


        return $pageSocialSeoSetting;
    }
}
