<?php

declare(strict_types = 1);

namespace App\Http\Controllers\PageSocialSeoSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageSocialSeoSetting\PageSocialSeoSettingRequest;
use App\Http\Resources\PageSocialSettingResource\PageSocialSeoSettingResource;
use App\Models\BlogPage;
use App\Models\PageSocialSeoSetting;
use App\Models\Post;
use App\Response\ApiResponse;
use App\Services\PageSocialSeoSetting\PageSocialSeoSettingService;
use Illuminate\Http\Request;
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

    public function focusKeyword(Request $request, $pageType, $pageId){
        try{
            if($request->has('keywords')){
                switch (strtolower(trim($pageType))) {
                    case 'post':
                        Post::where('id',$pageId)->update(['focus_keywords' => $request->keywords]);
                        break;                    
                    case 'page':
                        BlogPage::where('id',$pageId)->update(['focus_keywords' => $request->keywords]);
                        break;                    
                    default:
                        # code...
                        break;
                }
                return ApiResponse::success([], "Focus keyword saved successfully.");
            }
            return ApiResponse::error([], "Focus keyword not saved");
        }catch (\Exception $e){
            return ApiResponse::error([], $e->getMessage());
        }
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
