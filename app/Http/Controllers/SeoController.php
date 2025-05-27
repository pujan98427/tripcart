<?php

namespace App\Http\Controllers;

use App\CacheService\HeaderCacheService;
use App\Http\Requests\SeoDetailRequest;
use App\Http\Requests\SeoRequest;
use App\Http\Resources\SeoResource;
use App\Models\Seo;
use App\Models\SeoPageType;
use App\Response\ApiResponse;
use App\Services\Feature\BulkImportRedirectionService;
use Illuminate\Http\JsonResponse;

class SeoController extends Controller
{
    public function index()
    {
        $seo = Seo::select(['id', 'trip', 'destination', 'activity', 'post_category', 'post', 'blog_page', 'client_account', 'is_breadcrumb_enabled', 'breadcrumb_separator', 'homepage_label'])
            ->where("agency_id", userAgency('id'))
            ->first();
        if ($seo) {
            return new SeoResource($seo);
        } else {
            return ApiResponse::error([], 'SEO not available', 200);
        }
    }

    public function update(SeoRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        if (!$validatedData) {
            return ApiResponse::error([], 'SEO not updated');
        }
        
        $seo = userAgency()->seo;

        $isSlugUpdated = false;
        if ($seo) {
            if($seo->trip != $request->trip){
                BulkImportRedirectionService::addRedirectionForNewHost($seo->trip, $request->trip);
                BulkImportRedirectionService::addNewRediretcion($seo->trip, $request->trip);
                $isSlugUpdated = true;
            }
            if($seo->destination != $request->destination){
                BulkImportRedirectionService::addRedirectionForNewHost($seo->destination, $request->destination);
                BulkImportRedirectionService::addNewRediretcion($seo->destination, $request->destination);
                $isSlugUpdated = true;
            }
            if($seo->activity != $request->activity){
                BulkImportRedirectionService::addRedirectionForNewHost($seo->activity, $request->activity);
                BulkImportRedirectionService::addNewRediretcion($seo->activity, $request->activity);
                $isSlugUpdated = true;
            }
            if($seo->post_category != $request->post_category){
                BulkImportRedirectionService::addNewRediretcion($seo->post_category, $request->post_category);
                $isSlugUpdated = true;
            }
            if($seo->client_account != $request->client_account){
                BulkImportRedirectionService::addNewRediretcion($seo->client_account, $request->client_account);
                $isSlugUpdated = true;
            }
            if($seo->post != $request->post){
                BulkImportRedirectionService::addNewRediretcion($seo->post, $request->post);
                $isSlugUpdated = true;
            }
            // clear the cache of navigation if slug is updated
            if($isSlugUpdated){
                $headerCacheService = new HeaderCacheService();
                $headerCacheService->resetCache();
            }
        }
        
        Seo::updateOrCreate([
            'agency_id' => userAgency('id'),
        ], [
            'user_id'   => auth()->id(),
            'trip'                   => $request->trip,
            'destination'            => $request->destination,
            'activity'               => $request->activity,
            'post_category'          => $request->post_category,
            'client_account'          => $request->client_account,
            'post'                   => $request->post,
            'blog_page'              => $request->page,
            'is_breadcrumb_enabled'  => $request->is_breadcrumb_enabled ? 1 : 0,
            'breadcrumb_separator'   => $request->breadcrumb_separator,
            'homepage_label'         => $request->homepage_label,
        ]);

        $domain = auth()->user()->agency->domain;
        return ApiResponse::created("Updated successfully", 200);
    }

    public function updateDetail(SeoDetailRequest $request)
    {
        $seo = Seo::query()
            ->where("agency_id", userAgency('id'))
            ->first();
        if (!$seo) {
            return ApiResponse::error([], 'SEO not found');
        }
        $seo->seoDetails()->updateOrCreate([
            'seo_page_type_id' => SeoPageType::where('identifier', $request->seo_page_type_identifier)->first()->id,
        ], [
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return ApiResponse::created("Updated successfully", 200);
    }

    public function getReservedSeo()
    {

    }
}
