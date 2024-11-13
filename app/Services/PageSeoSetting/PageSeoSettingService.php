<?php

declare(strict_types = 1);

namespace App\Services\PageSeoSetting;

use App\Enums\PageSeoSettingType;
use App\Models\PageSeoSetting;
use App\Repositories\PageSeoSettingRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ItemNotFoundException;

class PageSeoSettingService
{
    public function __construct(private readonly PageSeoSettingRepository $pageSeoSettingRepository)
    {
    }

    public function updateOrCreate($data)
    {
        $data['seoable_type'] = $this->getSeoableTypeClass($data['seoable_type']);

        if ($data['seoable_id'] != 0) {
            if (!$this->checkSeoableAccess($data['seoable_type']->value, $data['seoable_id'])) {
                throw new ItemNotFoundException("Item not found to save this seo setting");
            }
        }

        return $this->pageSeoSettingRepository->updateOrCreate($data);
    }

    private function getSeoableTypeClass(string $seoableType): PageSeoSettingType
    {
        $seoableType = strtoupper($seoableType);
        return constant("App\Enums\PageSeoSettingType::{$seoableType}");
    }

    private function checkSeoableAccess(string $class, int $id): bool
    {
        /** @var Model $class */
        return (bool)$class::query()
            ->where([
                'id' => $id,
                'agency_id' => auth()->user()->agency_id
            ])
            ->count();
    }

    public function getSeoSetting(int $seoableId, string $seoableType, int $agencyId): PageSeoSetting|null
    {
        return $this->pageSeoSettingRepository->getSeoSetting($seoableId, $this->getSeoableTypeClass($seoableType), $agencyId);
    }

    public function getAgencySeoSetting(int $agencyId, string $seoableType): PageSeoSetting|null
    {
        return $this->pageSeoSettingRepository->getGenericSeoSetting($agencyId, $this->getSeoableTypeClass($seoableType));
    }
}
