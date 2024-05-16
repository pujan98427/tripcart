<?php

namespace App\Http\Controllers\Frontend;

use DB;
use App\Models\Seo;
use App\Models\Agency;
use App\Models\TripActivity;
use Illuminate\Http\Request;
use App\Models\TripDestination;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\ActivityIndexResource;
use App\Http\Resources\DestinationIndexResource;
use App\Http\Resources\DestinationIndexCollection;
use App\Models\DifficultyLevel;
use App\Traits\AgencyHomePage;

class DestinationFrontController extends Controller
{
    use AgencyHomePage;

    public function index(Request $request, $domain, $destination_url)
    {
        $domain = $domain;

        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();

        $seo = $agency->user->seo;

        $homeUrl = $this->useAgencyHomePage('', $agency);

        if ($destination_url === $seo->destination) {
            $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

            $breadcrumbs = [
                [
                    'url' => $homeUrl,
                    'label' => $seo->homepage_label ?: 'Home'
                ],
                [
                    'url' => null,
                    'label' => 'Destinations'
                ],
            ];

            $destination_cache_name = "destinations_list_" . $agency->user->slug;
            if (Cache::get($destination_cache_name)) {
                $destinations = Cache::get($destination_cache_name);

                return view('frontend.destinations.index', [
                    'destinations' => $destinations,
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'prefixUrl' => $homeUrl . '/' . $seo->destination,
                    'navigations' => $agency->navigationMenuProvider()
                ]);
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

                return view('frontend.destinations.index', [
                    'destinations' => $formatted_destinations->resolve(),
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'prefixUrl' => $homeUrl . '/' . $seo->destination,
                    'navigations' => $agency->navigationMenuProvider()
                ]);
            }
        } else {
            abort(404);
        }
    }

    public function customDomainIndex(Request $request, $destination_url)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;

        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();

        $seo = $agency->user->seo;

        $homeUrl = $this->useAgencyHomePage('', $agency);

        if ($destination_url === $seo->destination) {
            $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

            $breadcrumbs = [
                [
                    'url' => $homeUrl,
                    'label' => $seo->homepage_label ?: 'Home'
                ],
                [
                    'url' => null,
                    'label' => 'Destinations'
                ],
            ];

            $destination_cache_name = "destinations_list_" . $agency->user->slug;
            if (Cache::get($destination_cache_name)) {
                $destinations = Cache::get($destination_cache_name);

                return view('frontend.destinations.index', [
                    'destinations' => $destinations,
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'prefixUrl' => $homeUrl . '/' . $seo->destination,
                    'navigations' => $agency->navigationMenuProvider()
                ]);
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

                return view('frontend.destinations.index', [
                    'destinations' => $formatted_destinations->resolve(),
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'prefixUrl' => $homeUrl . '/' . $seo->destination,
                    'navigations' => $agency->navigationMenuProvider()
                ]);
            }
        } else {
            abort(404);
        }
    }
    public function show(Request $request, $domain, $destination_url, $destintation_slug)
    {
        $domain = $domain;
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        //all destinations name in filter
        $destinations = TripDestination::whereUserId($agency->user->id)->withCount('trips')->get()->sortByDesc('created_by')->groupBy('parent_id');
        if (count($destinations) > 0) {
            $destinations['root'] = $destinations[''];
            unset($destinations['']);
        }
        //all activities name in filter
        $activities = TripActivity::whereUserId($agency->user->id)->withCount('trips')->get();
        //all difficulty level in filter
        $difficulty_levels = DifficultyLevel::whereUserId($agency->user->id)->withCount('trips')->get();
        //search trips based on the filter parameters
        $url = env('HOSTING_DOMAIN_URL');
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        if ($destination_url === $seo->destination) {
            if (Cache::has($destintation_slug)) {
                $destination = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->destination", 'label' => 'Destinations'],
                    ['url' => "#", 'label' => $destination->name],
                ];
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($destination = TripDestination::whereSlug($destintation_slug)->whereUserId($agency->user->id)->first()) {
                $destination = new DestinationIndexResource($destination);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->destination", 'label' => 'Destinations'],
                    ['url' => "#", 'label' => $destination->name],
                ];
                Cache::put($destination->slug, $destination);
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } elseif ($destination_url === $seo->activity) {
            if (Cache::has($destintation_slug)) {
                $activity = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->activity", 'label' => 'Activities'],
                    ['url' => "#", 'label' => $activity->name],
                ];
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($activity = TripActivity::whereSlug($destintation_slug)->whereUserId($agency->user->id)->first()) {
                $activity = new ActivityIndexResource($activity);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->activity", 'label' => 'Activities'],
                    ['url' => "#", 'label' => $activity->name],
                ];
                Cache::put($activity->slug, $activity);
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } else {
            abort(404);
        }
    }
    public function customDomainShow(Request $request, $destination_url, $destintation_slug)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;

        $seo = $agency->user->seo;
        //all destinations name in filter
        $destinations = TripDestination::whereUserId($agency->user->id)->withCount('trips')->get()->sortByDesc('created_by')->groupBy('parent_id');
        if (count($destinations) > 0) {
            $destinations['root'] = $destinations[''];
            unset($destinations['']);
        }
        //all activities name in filter
        $activities = TripActivity::whereUserId($agency->user->id)->withCount('trips')->get();
        //all difficulty level in filter
        $difficulty_levels = DifficultyLevel::whereUserId($agency->user->id)->withCount('trips')->get();
        //search trips based on the filter parameters
        $url = env('HOSTING_DOMAIN_URL');
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        if ($destination_url === $seo->destination) {
            if (Cache::has($destintation_slug)) {
                $destination = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->destination", 'label' => 'Destinations'],
                    ['url' => "#", 'label' => $destination->name],
                ];
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($destination = TripDestination::whereSlug($destintation_slug)->whereUserId($agency->user->id)->first()) {
                $destination = new DestinationIndexResource($destination);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->destination", 'label' => 'Destinations'],
                    ['url' => "#", 'label' => $destination->name],
                ];
                Cache::put($destination->slug, $destination);
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } elseif ($destination_url === $seo->activity) {
            if (Cache::has($destintation_slug)) {
                $activity = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->activity", 'label' => 'Activities'],
                    ['url' => "#", 'label' => $activity->name],
                ];
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($activity = TripActivity::whereSlug($destintation_slug)->whereUserId($agency->user->id)->first()) {
                $activity = new ActivityIndexResource($activity);
                $breadcrumbs = [
                    ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "https://$domain.$url/$seo->activity", 'label' => 'Activities'],
                    ['url' => "#", 'label' => $activity->name],
                ];
                Cache::put($activity->slug, $activity);
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } else {
            abort(404);
        }
    }
}
