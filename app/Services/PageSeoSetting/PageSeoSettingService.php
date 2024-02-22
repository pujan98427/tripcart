<?php

declare(strict_types = 1);

namespace App\Services\PageSeoSetting;

use App\Enums\PageSeoSettingType;
use App\Models\PageSeoSetting;
use App\Repositories\PageSeoSettingRepository;

class PageSeoSettingService
{
    public function __construct(private readonly PageSeoSettingRepository $pageSeoSettingRepository)
    {
    }

    public function updateOrCreate($data)
    {
        $data['seoable_type'] = $this->getSeoableTypeClass($data['seoable_type']);

        return $this->pageSeoSettingRepository->updateOrCreate($data);
    }

    private function getSeoableTypeClass(string $seoableType): PageSeoSettingType
    {
        $seoableType = strtoupper($seoableType);
        return constant("App\Enums\PageSeoSettingType::{$seoableType}");
    }

    public function getSeoSetting(int $seoableId, string $seoableType): PageSeoSetting|null
    {
        return $this->pageSeoSettingRepository->getSeoSetting($seoableId, $this->getSeoableTypeClass($seoableType));
    }
}
