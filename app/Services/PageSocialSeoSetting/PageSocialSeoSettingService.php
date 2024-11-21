<?php

declare(strict_types = 1);

namespace App\Services\PageSocialSeoSetting;

use App\Enums\PageSeoSettingType;
use App\Models\PageSocialSeoSetting;
use App\Repositories\PageSocialSeoSettingRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ItemNotFoundException;
use Illuminate\Validation\UnauthorizedException;

class PageSocialSeoSettingService
{
    public function __construct(private readonly PageSocialSeoSettingRepository $pageSocialSeoSettingRepository)
    {
    }

    public function updateOrCreate($data): PageSocialSeoSetting
    {
        $data['seoable_type'] = $this->getSeoableTypeClass($data['seoable_type']);

        if ($data['seoable_id'] != 0){
            if (!$this->checkSeoableAccess($data['seoable_type']->value, $data['seoable_id'])) {
                throw new ItemNotFoundException("Item not found to save this seo setting");
            }
        }

        $pageSocialSeoSetting = $this->pageSocialSeoSettingRepository->updateOrCreate($data);

        if (!empty($data['gallery_id'])) {
            $pageSocialSeoSetting->galleries()->sync([$data['gallery_id']]);
        }

        return $pageSocialSeoSetting;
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

    public function getSeoSetting(int $seoableId, int $agencyId, string $seoableType, string $type): PageSocialSeoSetting|null
    {
        return $this->pageSocialSeoSettingRepository->getSeoSetting(
            $seoableId,
            $agencyId,
            $this->getSeoableTypeClass($seoableType),
            $type
        );
    }

    public function deleteImage(PageSocialSeoSetting $pageSocialSeoSetting): bool
    {
        if ((($pageSocialSeoSetting->seoable && auth()->id() !== $pageSocialSeoSetting->seoable->user_id)) || userAgency('id') !== $pageSocialSeoSetting->agency_id) {
            throw new UnauthorizedException("You are not allowed to remove this image");
        }

        return (bool)$pageSocialSeoSetting->galleries()->detach();
    }
}
