<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityIndexResource;
use App\Http\Resources\SeoMapper;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Translation;
use App\Models\TripActivity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $agency              = agency();
        $seo                 = $agency->seo ?? $agency->user->seo;
        $activitySeoDetail   = $seo->seoDetails()
            ->whereHas("seoPageType", function ($q) {
                $q->where('identifier', 'activity');
            })->first();
        $page_title          = $activitySeoDetail->title ?? null;
        $page_description    = $activitySeoDetail->description ?? null;
        $agencyDomainURL     = agencyDomainURL();
        $site_url            = "$agencyDomainURL/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $translations = Translation::pluck('english','keywords')->toArray();
        $breadcrumbs         = [
            ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => $translations['Activities'] ?? 'Activities'],
        ];
        
            $activities           = TripActivity::query()
                ->where('agency_id', $agency->id)
                ->with([
                    'galleries',
                    'trips' => function ($query) {
                        $query->where('is_active', 1);
                    }
                ])->get();
            $formatted_activities = ActivityIndexResource::collection($activities);
            return view(
                'frontend.activities.index',
                [
                    'page_title'          => $page_title,
                    'page_description'    => $page_description,
                    'activities'          => $formatted_activities->resolve(),
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url'            => $site_url,
                    'navigations'         => $agency->navigationMenuProvider(),
                    "seoMataHeaders" => $this->seoMetaHeaders()
                ]
            );
        
    }

    public function seoMetaHeaders()
    {
        $seoMataHeaders = [];
        $seoMataHeader =  PageSeoSetting::filterByAgency()->filterByActivity()->whereNull('seoable_id')->first()?: new \stdClass();
        $socialSettings  = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByActivity()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper = new SeoMapper();
            $seoMataHeaders = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }

}
