<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityIndexResource;
use App\Models\Agency;
use App\Models\TripActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ActivityFrontController extends Controller
{
    public function index(Request $request,$activity_url)
    {
        $agency = agency();
        $seo = $agency->user->seo;
        if ($activity_url === $seo->activity) {
            $activities = TripActivity::where('user_id', $agency->user->id)->where('agency_id', auth()->user()->agency_id)->with('galleries', 'trips')->get();
            $activities = ActivityIndexResource::collection($activities);
            $breadcrumbs = [
                ['url' => '#', 'label' => 'Home'],
                ['url' => '#', 'label' => 'Destination'],
                ['url' => '#', 'label' => 'Nepal'],
                ['url' => null, 'label' => 'Everest Base Camp Trek: See the Majestic Mt. Everest'],
            ];
            return view('frontend.activities.index', compact('activities', 'breadcrumbs'));
        } else {
            abort(404);
        }
    }
    public function show(Request $request, $activity_url, $activity_slug)
    {
        $agency = agency();
        $seo = $agency->user->seo;
        if ($activity_url === $seo->activity) {
            if (Cache::has($activity_slug)) {
                $activity = Cache::get($activity_slug);
                return view('frontend.activities.show', compact('activity'));
            } elseif ($activity = TripActivity::whereSlug($activity_slug)->where('agency_id', auth()->user()->agency_id)->first()) {
                Cache::put($activity->slug, $activity);
                return view('frontend.activities.show', compact('activity'));
            } else {
                abort(404);
            }
        } else {
            abort(404);
        }
    }

    public function indexList()
    {
        $activities = TripActivity::where('user_id', auth()->user()->id)->where('agency_id', auth()->user()->agency_id)->with('galleries', 'trips')->get();
        $breadcrumbs = [
            ['url' => '#', 'label' => 'Home'],
            ['url' => '#', 'label' => 'Destination'],
            ['url' => '#', 'label' => 'Nepal'],
            ['url' => null, 'label' => 'Everest Base Camp Trek: See the Majestic Mt. Everest'],
        ];
        $activities = ActivityIndexResource::collection($activities);
        return view('frontend.activities.index', compact('activities', 'breadcrumbs'));
    }
}
