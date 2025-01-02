<?php

namespace App\Http\Controllers\Frontend;

use App\CacheService\TripActivityCacheService;
use App\Http\Controllers\Controller;
use App\Models\Translation;
use App\Models\TripActivity;
use App\Services\Redis\Client\RedisService;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    protected TripActivityCacheService $activityCacheService;
    private RedisService $redisService;

    public function __construct(TripActivityCacheService $activityCacheService, RedisService $redisService)
    {
        $this->activityCacheService = $activityCacheService;
        $this->redisService         = $redisService;
    }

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
        $translations        = $this->redisService->get('translations');
        if (empty($agencyTranslations)) {
            $agencyTranslations = [];
            if ($agency) {
                    $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                        $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                    }])->get();
                    $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                        // Check if agencyTranslations exists and has a translated_value
                        $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                        // Use translated_value if present, otherwise fallback to the keyword
                        return [$translation->keywords => $translatedValue ?? $translation->keywords];
                    })->toArray();
            }
            //check if agencyTranslation is empty array or not
            if (empty($agencyTranslations)) {
                $agencyTranslations = Translation::pluck('english','keywords')->toArray();
            }
            $this->redisService->set('translations', $agencyTranslations);
            $translations = $this->redisService->get('translations');
        }
        $breadcrumbs         = [
            ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => $translations['Activities'] ?? 'Activities'],
        ];
        // Check if activities listing is cached
        $cachedActivities = $this->redisService->get('activities_listing');
        if (!$cachedActivities) {
            $activities           = TripActivity::query()
            ->where('agency_id', $agency->id)
            ->with([
                'galleries',
                'trips' => function ($query) {
                    $query->where('is_active', 1);
                }
            ])->get();
            if ($activities->count() > 0){
                $this->activityCacheService->updateCache($activities->first());
            }
            $cachedActivities = $this->redisService->get('activities_listing');
        }
        $activities     = $cachedActivities ?? collect([]);
        $seoMetaHeaders = $this->redisService->get('activities-seo-meta-header');
        return view(
            'frontend.activities.index',
            [
                'page_title'          => $page_title,
                'page_description'    => $page_description,
                'activities'          => $activities,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url'            => $site_url,
                'navigations'         => $agency->navigationMenuProvider(),
                "seoMataHeaders"      => $seoMetaHeaders ?? [],
            ]
        );

    }

}
