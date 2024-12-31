<?php

namespace App\CacheService;

use App\Http\Resources\DestinationIndexCollection;
use App\Http\Resources\SeoMapper;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\TripDestination;
use App\Services\Redis\Agency\RedisService;
use App\Services\Destination\DestinationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DestinationCacheService
{
    protected $redisService;
    protected $destinationService;

    public function __construct()
    {
        $this->redisService = new RedisService();
        $this->destinationService = new DestinationService();
    }

    /**
     * Update the Redis cache for a given destination.
     *
     * @param TripDestination $destination
     * @return void
     */
    public function updateCache(TripDestination $destination)
    {
        $this->redisService->set($destination->slug, $destination);
        $destinationDetails = $this->destinationService->destinationDetail($destination);
        if ($destinationDetails) {
            $this->separateRelations($destinationDetails);
            $this->seoMetaHeader($destinationDetails);
            //update listing page cache also
            $this->separateListRelations($destination);
            $this->seoMetaHeadersList();

        } else {
            $this->resetCache($destination->slug);
        }
    }

    public function separateRelations($destination)
    {
        $this->redisService->set("$destination->slug-seo-setting", $destination->seoSetting);
        $this->redisService->set("$destination->slug-seo-social-setting", $destination->seoSocialSetting);
        $this->redisService->set("$destination->slug-galleries", $destination->galleries);
        $this->redisService->set("$destination->slug-trips", $destination->trips);
        $this->redisService->set("$destination->slug-parent-destination", $destination->parentDestination);
        $this->redisService->set("$destination->slug-child-destinations", $destination->childDestinations);
        $this->redisService->set("$destination->slug-parent-trips-count", $destination->parentTripsCount);
        $this->redisService->set("$destination->slug-trips-count", $destination->tripsCount);
        $this->redisService->set("$destination->slug-default-image", $destination->defaultImage);
    }

    public function separateListRelations($destination)
    {
        $destinations = DB::table('trip_destinations')
            ->where('trip_destinations.agency_id', $destination->agency_id)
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
        $this->redisService->set("destination-list", $formatted_destinations);
    }

    public function seoMetaHeadersList()
    {
        $seoMetaHeaders = [];
        $seoMetaHeader = PageSeoSetting::filterByAgency()->filterByDestination()->whereNull('seoable_id')->first()?: new \stdClass();
        $socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByDestination()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMetaHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMetaHeaders                = $mapper->toArray($seoMetaHeader);
        }
        $this->redisService->set("destination-list-seo-meta-headers", $seoMetaHeaders);
    }

    public function seoMetaHeader($destination)
    {
        $seoMetaHeader = $this->destinationService->seoMetaHeader($destination);
        $this->redisService->set("$destination->slug-seo-meta-header", $seoMetaHeader);
    }

    public function resetCache($slug)
    {
        $this->redisService->delete($slug);
    }
}
