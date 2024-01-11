<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\TripActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ActivityFrontController extends Controller
{
    public function index(Request $request, $domain, $activity_url)
    {
        $domain = $domain;
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        if ($activity_url === $seo->activity) {
            $activities = TripActivity::where('user_id', $agency->user->id)->whereNull('parent_id')->get();
            return view('frontend.activities.index', compact('activities'));
        } else {
            return 404;
        }
    }
    public function show(Request $request, $domain, $activity_url, $activity_slug)
    {
        $domain = $domain;
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        if ($activity_url === $seo->activity) {
            if (Cache::has($activity_slug)) {
                $activity = Cache::get($activity_slug);
                return view('frontend.activities.show', compact('activity'));
            } elseif ($activity = TripActivity::whereSlug($activity_slug)->first()) {
                Cache::put($activity->slug, $activity);
                return view('frontend.activities.show', compact('activity'));
            } else {
                return 404;
            }
        } else {
            return 404;
        }
    }
}
