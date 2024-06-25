<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeoDetailRequest;
use App\Http\Requests\SeoRequest;
use App\Http\Resources\SeoResource;
use App\Models\Seo;
use App\Models\SeoPageType;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function index()
    {
        $seo = Seo::select(['id', 'trip', 'destination', 'activity', 'post_category', 'post', 'blog_page', 'is_breadcrumb_enabled', 'breadcrumb_separator', 'homepage_label', 'is_trip_schema_enabled', 'is_post_schema_enabled', 'is_faq_schema_enabled'])
            ->where('user_id', auth()->id())
            ->where("agency_id", userAgency()->id)
            ->first();
        if ($seo) {
            return new SeoResource($seo);
        }
        else {
            return ApiResponse::error([], 'SEO not found');
        }
    }

    public function update(SeoRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        if (!$validatedData) {
            return ApiResponse::error([], 'SEO not updated');
        }
        Seo::updateOrCreate([
            'user_id' => auth()->id(),
            'agency_id' => auth()->user()->agency_id,
        ], [
            'trip'                   => $request->trip,
            'destination'            => $request->destination,
            'activity'               => $request->activity,
            'post_category'          => $request->post_category,
            'post'                   => $request->post,
            'blog_page'              => $request->page,
            'is_breadcrumb_enabled'  => $request->is_breadcrumb_enabled ? 1 : 0,
            'breadcrumb_separator'   => $request->breadcrumb_separator,
            'homepage_label'         => $request->homepage_label,
            'is_trip_schema_enabled' => $request->is_trip_schema_enabled ? 1 : 0,
            'is_post_schema_enabled' => $request->is_post_schema_enabled ? 1 : 0,
            'is_faq_schema_enabled'  => $request->is_faq_schema_enabled ? 1 : 0,
        ]);

        $domain = auth()->user()->agency->domain;
        Cache::forget($domain . '__default_navigation');
        Cache::forget($domain . '__default_of_many_menu');

        return ApiResponse::created("Updated successfully", 200);
    }

    public function updateDetail(SeoDetailRequest $request)
    {
        $seo = Seo::where('user_id', auth()->id())
            ->where("agency_id", userAgency()->id)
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
}
