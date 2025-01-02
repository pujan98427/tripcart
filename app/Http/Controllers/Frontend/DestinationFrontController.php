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
use Illuminate\Support\Facades\DB;
use App\Services\Redis\Client\RedisService;

class DestinationFrontController extends Controller
{
    use AgencyHomePage;
    protected $redisService;

    public function __construct()
    {
        $this->redisService = new RedisService();
    }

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
        
        $translations = $this->redisService->get('translations');
        if (empty($agencyTranslations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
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
        $breadcrumbs            = [
            ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => $translations['Destinations'] ?? 'Destinations'],
        ];
        $formatted_destinations = $this->redisService->get('destination-list');
        $seoMataHeaders = $this->redisService->get('destination-list-seo-meta-headers');
        if (!$seoMataHeaders) {
            $seoMataHeaders = $this->seoMetaHeaders();
            $this->redisService->set('destination-list-seo-meta-headers', $seoMataHeaders);
            $seoMataHeaders = $this->redisService->get('destination-list-seo-meta-headers');
        }
            if(!$formatted_destinations){
                $destinations = DB::table('trip_destinations')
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
                $this->redisService->set('destination-list',$formatted_destinations);
                $formatted_destinations = $this->redisService->get('destination-list');
            }
            return view('frontend.destinations.index', [
                'destinations'        => $formatted_destinations->resolve(),
                'page_title'          => $destinationSeoDetail->title ?? null,
                'page_description'    => $destinationSeoDetail->description ?? null,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'prefixUrl'           => $homeUrl . '/' . $seo->destination,
                'navigations'         => $agency->navigationMenuProvider(),
                "seoMataHeaders"      => $seoMataHeaders
            ]);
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
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $translations = $this->redisService->get('translations');
        if (empty($agencyTranslations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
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
        if ($destination_url === $seo->destination) {
            if ($destination = TripDestination::whereSlug($destintation_slug)->where('agency_id', $agency->id)->first()) {
                $destination = new DestinationIndexResource($destination);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->destination", 'label' => $translations['Destinations']],
                    ['url' => "#", 'label' => $destination->name],
                ];
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } elseif ($destination_url === $seo->activity) {
            if ($activity = TripActivity::whereSlug($destintation_slug)->where('agency_id', agency('id'))->first()) {
                $activity    = new ActivityIndexResource($activity);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->activity", 'label' => $translations['Activities']],
                    ['url' => "#", 'label' => $activity->name],
                ];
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
        
        $translations = $this->redisService->get('translations');
        if (empty($agencyTranslations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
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
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        if ($destination_url === $seo->destination) {
            if ($destination = TripDestination::whereSlug($destintation_slug)->where('agency_id', $agency->id)->first()) {
                $destination = new DestinationIndexResource($destination);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->destination", 'label' => $translations['Destinations']],
                    ['url' => "#", 'label' => $destination->name],
                ];
                return view('frontend.destinations.show', ['destination' => $destination, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } elseif ($destination_url === $seo->activity) {
            if ($activity = TripActivity::whereSlug($destintation_slug)->where('agency_id', $agency->id)->first()) {
                $activity    = new ActivityIndexResource($activity);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => "$agencyDomainURL/$seo->activity", 'label' => $translations['Activities']],
                    ['url' => "#", 'label' => $activity->name],
                ];
                return view('frontend.activities.show', ['activity' => $activity, 'breadcrumbs' => $breadcrumbs, 'breadcrumb_settings' => $breadcrumb_settings, 'destinations' => $destinations, 'activities' => $activities, 'difficulty_levels' => $difficulty_levels]);
            } else {
                abort(404);
            }
        } else {
            abort(404);
        }
    }
}
