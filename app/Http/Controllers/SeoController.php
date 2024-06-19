<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeoRequest;
use App\Http\Resources\SeoResource;
use App\Models\Seo;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
class SeoController extends Controller
{
    public function index(): SeoResource
    {
        $seo             = Seo::select(['trip', 'destination', 'activity', 'post_category', 'post', 'blog_page', 'is_breadcrumb_enabled', 'breadcrumb_separator', 'homepage_label', 'is_trip_schema_enabled', 'is_post_schema_enabled', 'is_faq_schema_enabled'])
            ->where('user_id', auth()->id())
            ->first();
        return new SeoResource($seo);
    }

    public function update(SeoRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        if (!$validatedData) {
            return ApiResponse::error([], 'SEO not updated');
        }
        Seo::updateOrCreate([
            'user_id' => auth()->id(),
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
}
