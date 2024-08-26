<?php

declare(strict_types=1);

namespace App\Http\Controllers\PageSeoSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageSeoSetting\PageSeoSettingRequest;
use App\Http\Resources\PageSeoSetting\PageSeoSettingResource;
use App\Response\ApiResponse;
use App\Services\PageSeoSetting\PageSeoSettingService;
use Illuminate\Http\JsonResponse;

class PageSeoSettingController extends Controller
{
    public function __construct(private readonly PageSeoSettingService $pageSeoSettingService)
    {
    }

    public function store(PageSeoSettingRequest $request): JsonResponse
    {
        return ApiResponse::success(
            PageSeoSettingResource::make($this->pageSeoSettingService->updateOrCreate($request->validated()))->resolve(),
            'SEO Setting saved successfully'
        );
    }

    public function show(int $seoableId, string $seoableType, int $agencyId): JsonResponse
    {
        $pageSeoSetting = $this->pageSeoSettingService->getSeoSetting($seoableId, $seoableType, $agencyId);
        if (!$pageSeoSetting) {
            return ApiResponse::successObject(null);
        }

        return ApiResponse::success(PageSeoSettingResource::make($pageSeoSetting)->resolve());
    }
}
