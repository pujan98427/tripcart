<?php

declare(strict_types = 1);

namespace App\Http\Controllers\PageSocialSeoSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageSocialSeoSetting\PageSocialSeoSettingRequest;
use App\Http\Resources\PageSocialSettingResource\PageSocialSeoSettingResource;
use App\Models\PageSocialSeoSetting;
use App\Response\ApiResponse;
use App\Services\PageSocialSeoSetting\PageSocialSeoSettingService;
use Illuminate\Http\JsonResponse;

class PageSocialSeoSettingController extends Controller
{
    public function __construct(private readonly PageSocialSeoSettingService $pageSocialSeoSettingService)
    {
    }

    public function store(PageSocialSeoSettingRequest $request): JsonResponse
    {
        return ApiResponse::success(
            PageSocialSeoSettingResource::make(
                $this->pageSocialSeoSettingService->updateOrCreate($request->validated())
            )->resolve(),
            'SEO Setting saved successfully'
        );
    }

    public function show(int $seoableId, int $agencyId, string $seoableType, string $type): JsonResponse
    {
        $pageSocialSeoSetting = $this->pageSocialSeoSettingService->getSeoSetting($seoableId, $agencyId, $seoableType, $type);
        if (!$pageSocialSeoSetting) {
            return ApiResponse::success(null);
        }

        return ApiResponse::success(PageSocialSeoSettingResource::make($pageSocialSeoSetting)->resolve());
    }

    public function deleteImage(PageSocialSeoSetting $pageSocialSeoSetting): JsonResponse
    {
        $this->pageSocialSeoSettingService->deleteImage($pageSocialSeoSetting);

        return ApiResponse::success(null, 'Image removed successfully');
    }
}
