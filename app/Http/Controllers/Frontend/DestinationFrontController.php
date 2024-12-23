<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityIndexResource;
use App\Http\Resources\DestinationIndexCollection;
use App\Http\Resources\DestinationIndexResource;
use App\Http\Resources\SeoMapper;
use App\Models\Agency;
use App\Models\DifficultyLevel;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Translation;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DestinationFrontController extends Controller
{
    use AgencyHomePage;

    public function index(Request $request)
    {
        $agency               = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->filterByDomain()->first();
        $seo                  = $agency->seo ?? $agency->user->seo;
        $destinationSeoDetail = $seo->seoDetails()
            ->whereHas("seoPageType", function ($q) {
                $q->where('identifier', 'destination');
            })->first();

        $agencyDomainURL        = agencyDomainURL();
        $site_url               = "$agencyDomainURL/$seo->destination";
        $homeUrl                = $this->useAgencyHomePage($agency);
        $breadcrumb_settings    = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        if ($agency ) {
            $translations = Cache::get('agencyTranslations_' . $agency->id);
        }else{
            $translations = Translation::pluck('english','keywords')->toArray();
        }
        $breadcrumbs            = [
            ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => $translations['Destinations'] ?? 'Destinations'],
        ];
        $destination_cache_name = "destinations_list_" . clientDomainKey();
        if (Cache::has($destination_cache_name)) {
            $destinations = Cache::get($destination_cache_name);

            return view('frontend.destinations.index', [
                'destinations'        => $destinations,
                'page_title'          => $destinationSeoDetail->title ?? null,
                'page_description'    => $destinationSeoDetail->description ?? null,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'prefixUrl'           => "$homeUrl/$seo->destination",
                'navigations'         => $agency->navigationMenuProvider(),
                "seoMataHeaders"      => $this->seoMetaHeaders()
            ]);
        } else {
            $destinations           = DB::table('trip_destinations')
                ->where('trip_destinations.agency_id', $agency->id)
                ->leftJoin('trip_destination_trip', 'trip_destinations.id', '=', 'trip_destination_trip.trip_destination_id')
                ->leftJoin('trips', function ($join) {
                    $join->on('trip_destination_trip.trip_id', '=', 'trips.id')
                        ->where('trips.is_active', '=', 1);
                })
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
                    'parentDestination.slug as parent_destination_slug',
                    DB::raw('COUNT(swe_trips.id) as trips_count'),
                    'galleries.image as image',
                    'galleries.title as image_title',
                    'galleries.caption as image_caption',
                    'galleries.width as image_width',
                    'galleries.height as image_height'
                )
                ->groupBy('trip_destinations.id', 'trip_destinations.name', 'trip_destinations.slug', 'trip_destinations.user_id', 'parentDestination.name', 'galleries.image', 'galleries.title', 'galleries.caption', 'galleries.width', 'galleries.height')
                ->get();
            $formatted_destinations = new DestinationIndexCollection($destinations);
            Cache::put($destination_cache_name, $formatted_destinations->resolve(), now()->addDay());

            return view('frontend.destinations.index', [
                'destinations'        => $formatted_destinations->resolve(),
                'page_title'          => $destinationSeoDetail->title ?? null,
                'page_description'    => $destinationSeoDetail->description ?? null,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'prefixUrl'           => $homeUrl . '/' . $seo->destination,
                'navigations'         => $agency->navigationMenuProvider(),
                "seoMataHeaders"      => $this->seoMetaHeaders()
            ]);
        }
    }


    public function seoMetaHeaders()
    {
        $seoMataHeaders = [];
        $seoMataHeader = PageSeoSetting::filterByAgency()->filterByDestination()->whereNull('seoable_id')->first()?: new \stdClass();
        $socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByDestination()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }

    public function show(Request $request, $destination_url, $destintation_slug)
    {
        $agency          = agency();
        $agencyDomainURL = agencyDomainURL();
        $seo             = $agency->user->seo;
        //all destinations name in filter
        $destinations = TripDestination::query()
            ->where('agency_id', $agency->id)
            ->withCount('trips')->get()
            ->sortByDesc('created_by')
            ->groupBy('parent_id');

        if (count($destinations) > 0) {
            $destinations['root'] = $destinations[''];
            unset($destinations['']);
        }
        //all activities name in filter
        $activities = TripActivity::where('agency_id', $agency->id)->withCount('trips')->get();
        //all difficulty level in filter
        $difficulty_levels = DifficultyLevel::where('agency_id', $agency->id)->withCount('trips')->get();
        //search trips based on the filter parameters
        $url                 = env('HOSTING_DOMAIN_URL');
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        if ($agency ) {
            $translations = Cache::get('agencyTranslations_' . $agency->id);
        }else{
            $translations = Translation::pluck('english','keywords')->toArray();
        }
        if ($destination_url === $seo->destination) {
            if (Cache::has($destintation_slug)) {
                $destination = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->destination", 'label' => $translations['Destinations']],
                    ['url' => "#", 'label' => $destination->name],
                ];
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($destination = TripDestination::whereSlug($destintation_slug)->where('agency_id', $agency->id)->first()) {
                $destination = new DestinationIndexResource($destination);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->destination", 'label' => $translations['Destinations']],
                    ['url' => "#", 'label' => $destination->name],
                ];
                Cache::put($destination->slug, $destination, now()->addDay());
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } elseif ($destination_url === $seo->activity) {
            if (Cache::has($destintation_slug)) {
                $activity    = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->activity", 'label' => $translations['Activities']],
                    ['url' => "#", 'label' => $activity->name],
                ];
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($activity = TripActivity::whereSlug($destintation_slug)->where('agency_id', agency('id'))->first()) {
                $activity    = new ActivityIndexResource($activity);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->activity", 'label' => $translations['Activities']],
                    ['url' => "#", 'label' => $activity->name],
                ];
                Cache::put($activity->slug, $activity, now()->addDay());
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
        $agency          = agency();
        $agencyDomainURL = agencyDomainURL();
        $seo             = $agency->user->seo;
        //all destinations name in filter
        $destinations = TripDestination::where('agency_id', $agency->id)->withCount('trips')->get()->sortByDesc('created_by')->groupBy('parent_id');
        if (count($destinations) > 0) {
            $destinations['root'] = $destinations[''];
            unset($destinations['']);
        }
        //all activities name in filter
        $activities = TripActivity::where('agency_id', $agency->id)->withCount('trips')->get();
        //all difficulty level in filter
        $difficulty_levels = DifficultyLevel::where('agency_id', $agency->id)->withCount('trips')->get();
        if ($agency ) {
            $translations = Cache::get('agencyTranslations_' . $agency->id);
        }else{
            $translations = Translation::pluck('english','keywords')->toArray();
        }
        //search trips based on the filter parameters
        $url                 = env('HOSTING_DOMAIN_URL');
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        if ($destination_url === $seo->destination) {
            if (Cache::has($destintation_slug)) {
                $destination = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->destination", 'label' => $translations['Destinations']],
                    ['url' => "#", 'label' => $destination->name],
                ];
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($destination = TripDestination::whereSlug($destintation_slug)->where('agency_id', $agency->id)->first()) {
                $destination = new DestinationIndexResource($destination);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->destination", 'label' => $translations['Destinations']],
                    ['url' => "#", 'label' => $destination->name],
                ];
                Cache::put($destination->slug, $destination, now()->addDay());
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } elseif ($destination_url === $seo->activity) {
            if (Cache::has($destintation_slug)) {
                $activity    = Cache::get($destintation_slug);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->activity", 'label' => $translations['Activities']],
                    ['url' => "#", 'label' => $activity->name],
                ];
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } elseif ($activity = TripActivity::whereSlug($destintation_slug)->where('agency_id', $agency->id)->first()) {
                $activity    = new ActivityIndexResource($activity);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->activity", 'label' => $translations['Activities']],
                    ['url' => "#", 'label' => $activity->name],
                ];
                Cache::put($activity->slug, $activity, now()->addDay());
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } else {
            abort(404);
        }
    }
}
