<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityIndexResource;
use App\Models\Agency;
use App\Models\TripActivity;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ActivityController extends Controller
{
    public function index(Request $request, $domain)
    {
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        $url = env('HOSTING_DOMAIN_URL');
        $site_url = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => 'Activities'],
        ];
        $activity_cache_name = "activities_list_" . $agency->user->slug;
        if (Cache::get($activity_cache_name)) {
            $activities = Cache::get($activity_cache_name);
            return view(
                'frontend.activities.index',
                [
                    'activities' => $activities,
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url' => $site_url,
                    'navigations' => $agency->navigationMenuProvider()
                ]
            );
        } else {
            $activities = TripActivity::where('user_id', $agency->user->id)
                            ->with([
                                'galleries',
                                'trips' => function ($query) {
                                    $query->where('is_active', 1);
                                }
                            ])->get();
            $formatted_activities = ActivityIndexResource::collection($activities);
            Cache::put($activity_cache_name, $formatted_activities->resolve());
            return view(
                'frontend.activities.index',
                [
                    'activities' => $formatted_activities->resolve(),
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url' => $site_url,
                    'navigations' => $agency->navigationMenuProvider()
                ]
            );
        }
    }
    public function customDomainIndex(Request $request)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;

        $seo = $agency->user->seo;
        $url = env('HOSTING_DOMAIN_URL');
        $site_url = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            ['url' => "https://$agency->custom_domain", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => 'Activities'],
        ];
        $activity_cache_name = "activities_list_" . $agency->user->slug;
        if (Cache::get($activity_cache_name)) {
            $activities = Cache::get($activity_cache_name);
            return view(
                'frontend.activities.index',
                [
                    'activities' => $activities,
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url' => $site_url,
                    'navigations' => $agency->navigationMenuProvider()
                ]
            );
        } else {
            $activities = TripActivity::where('user_id', $agency->user->id)
                            ->with([
                                'galleries',
                                'trips' => function ($query) {
                                    $query->where('is_active', 1);
                                }
                            ])->get();
            $formatted_activities = ActivityIndexResource::collection($activities);
            Cache::put($activity_cache_name, $formatted_activities->resolve());
            return view(
                'frontend.activities.index',
                [
                    'activities' => $formatted_activities->resolve(),
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url' => $site_url,
                    'navigations' => $agency->navigationMenuProvider()
                ]
            );
        }
    }
}
