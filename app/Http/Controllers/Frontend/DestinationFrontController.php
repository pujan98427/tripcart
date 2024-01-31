<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Agency;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityIndexResource;
use App\Http\Resources\DestinationIndexCollection;
use App\Http\Resources\DestinationIndexResource;
use App\Models\Seo;
use App\Models\TripActivity;
use App\Models\TripDestination;
use DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DestinationFrontController extends Controller
{
    public function index(Request $request, $domain, $destination_url)
    {
        $domain = $domain;
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        $url = env('HOSTING_DOMAIN_URL');
        if ($destination_url === $seo->destination) {
            $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
            $breadcrumbs = [
                ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => '#', 'label' => 'Destinations'],
            ];
            $destination_cache_name = "destinations_list_" . $agency->user->slug;
            if (Cache::get($destination_cache_name)) {
                $destinations = Cache::get($destination_cache_name);
                return view('frontend.destinations.index', ['destinations' => $destinations, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings]);
            } else {
                $destinations = DB::table('trip_destinations')
                    ->where('trip_destinations.user_id', $agency->user->id)
                    ->leftJoin('trip_destination_trip', 'trip_destinations.id', '=', 'trip_destination_trip.trip_destination_id')
                    ->leftJoin('trips', 'trip_destination_trip.trip_id', '=', 'trips.id')
                    ->leftJoin('galleryables', function ($join) {
                        $join->on('trip_destinations.id', '=', 'galleryables.galleryable_id')
                            ->where('galleryables.galleryable_type', '=', 'App\Models\TripDestination');
                    })
                    ->leftJoin('galleries', 'galleryables.gallery_id', '=', 'galleries.id')
                    ->leftJoin('trip_destinations as parentDestination', 'trip_destinations.parent_id', '=', 'parentDestination.id')
                    ->select(
                        'trip_destinations.id',
                        'trip_destinations.name',
                        'trip_destinations.slug',
                        'trip_destinations.user_id',
                        'parentDestination.name as parent_destination',
                        DB::raw('COUNT(swe_trips.id) as trips_count'),
                        'galleries.image as image',
                        'galleries.title as image_title',
                        'galleries.caption as image_caption'
                    )
                    ->groupBy('trip_destinations.id', 'trip_destinations.name', 'trip_destinations.slug', 'galleries.image', 'galleries.title', 'galleries.caption')
                    ->get();
                $formatted_destinations = new DestinationIndexCollection($destinations);
                Cache::put($destination_cache_name, $formatted_destinations->resolve());
                return view('frontend.destinations.index', ['destinations' => $formatted_destinations->resolve(), 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings]);
            }
        } elseif ($destination_url === $seo->activity) {
            $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
            $breadcrumbs = [
                ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => '#', 'label' => 'Activities'],
            ];
            $activity_cache_name = "activities_list_" . $agency->user->slug;
            if (Cache::get($activity_cache_name)) {
                $activities = Cache::get($activity_cache_name);
                return view('frontend.activities.index', ['activities' => $activities, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings]);
            } else {
                $activities = TripActivity::where('user_id', $agency->user->id)->with('galleries', 'trips')->get();
                $formatted_activities = ActivityIndexResource::collection($activities);
                Cache::put($activity_cache_name, $formatted_activities->resolve());
                return view('frontend.activities.index', ['activities' => $formatted_activities->resolve(), 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings]);
            }
        } else {
            return 404;
        }
    }
    public function show(Request $request, $domain, $destination_url, $destintation_slug)
    {
        $domain = $domain;
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        if ($destination_url === $seo->destination) {
            if (Cache::has($destintation_slug)) {
                $destination = Cache::get($destintation_slug);
                return view('frontend.destinations.show', compact('destination'));
            } elseif ($destination = TripDestination::whereSlug($destintation_slug)->first()) {
                Cache::put($destination->slug, $destination);
                return view('frontend.destinations.show', compact('destination'));
            } else {
                return 404;
            }
        } elseif ($destination_url === $seo->activity) {
            //code for activity detail page
        } else {
            return 404;
        }
    }
    public function indexList()
    {
        $destinations = DB::table('trip_destinations')
            ->where('trip_destinations.user_id', auth()->user()->id)
            ->leftJoin('trip_destination_trip', 'trip_destinations.id', '=', 'trip_destination_trip.trip_destination_id')
            ->leftJoin('trips', 'trip_destination_trip.trip_id', '=', 'trips.id')
            ->leftJoin('galleryables', function ($join) {
                $join->on('trip_destinations.id', '=', 'galleryables.galleryable_id')
                    ->where('galleryables.galleryable_type', '=', 'App\Models\TripDestination');
            })
            ->leftJoin('galleries', 'galleryables.gallery_id', '=', 'galleries.id')
            ->leftJoin('trip_destinations as parentDestination', 'trip_destinations.parent_id', '=', 'parentDestination.id')
            ->select(
                'trip_destinations.id',
                'trip_destinations.name',
                'trip_destinations.slug',
                'trip_destinations.user_id',
                'parentDestination.name as parent_destination',
                DB::raw('COUNT(swe_trips.id) as trips_count'),
                'galleries.image as image',
                'galleries.title as image_title',
                'galleries.caption as image_caption'
            )
            ->groupBy('trip_destinations.id', 'trip_destinations.name', 'trip_destinations.slug', 'galleries.image', 'galleries.title', 'galleries.caption')
            ->get();
        $seo = Seo::whereUserId(auth()->user()->id)->first();
        $url = env('HOSTING_DOMAIN_URL');
        $formatted_destinations = new DestinationIndexCollection($destinations);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            ['url' => "https://amyth.$url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => 'Destinations'],
        ];
        return view('frontend.destinations.index', ['destinations' => $formatted_destinations->resolve(), 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings]);
    }
}
