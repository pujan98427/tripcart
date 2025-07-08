<?php

namespace App\CacheService;

use App\Http\Resources\DestinationIndexCollection;
use App\Http\Resources\SeoMapper;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\TripDestination;
use App\Services\Redis\Agency\RedisService;
use App\Services\Destination\DestinationService;
use App\Traits\ValidatesClassName;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripDestinationCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected RedisService $redisService;
    protected DestinationService $destinationService;
    protected TripCacheService $tripCacheService;
    protected $model = TripDestination::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->destinationService = new DestinationService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given destination.
     *
     * @param $destination
     * @return void
     */
    public function updateCache($destination): void
    {
        $this->redisService->flushAll("homepage-destination-list");
        $this->redisService->set("trip-destination-$destination->slug", $destination->load(["seoSetting", "seoSocialSetting.galleries"]));
        $this->agencyTripDestinations($destination->agency_id);
        $destinationDetails = $this->destinationService->destinationDetail($destination);
        if ($destinationDetails) {
            $this->separateRelations($destinationDetails);
            $this->seoMetaHeader($destinationDetails);
            //update listing page cache also
            $this->separateListRelations($destination);
            $this->seoMetaHeadersList();
            $this->updateAssociatedTrip($destinationDetails->trips??[]);
        }
    }

    public function agencyTripDestinations($agency_id): void
    {
        $destinations = TripDestination::query()
        ->where('agency_id', $agency_id)
        ->where('parent_id', null)
        ->with(
            [
                'childDestinations' => function ($query) {
                    $query->withCount(['trips' => function ($builder) {
                        $builder->where('is_published', true);
                    }]);
                }
            ]
        )
        ->withCount(['trips' => function ($builder) {
            $builder->where('is_published', true);
        }])
        ->get()
        ->sortByDesc('created_by');
        $this->redisService->set("destinations", $destinations);
    }

    public function separateRelations($destination): void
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

    public function separateListRelations($destination): void
    {
        $destinations = TripDestination::with('defaultImage.image', 'parentDestination')
            ->where('agency_id', $destination->agency_id)
            ->withCount(['trips'=> function ($query) {
                $query->where('is_published', 1)
                    ->where('agency_id', userAgency('id'))
                    ->whereInitialFactory(false);
            }])
            ->get();
        $formatted_destinations = new DestinationIndexCollection($destinations);
        $this->redisService->set("destination-list", $formatted_destinations);
    }

    public function seoMetaHeadersList(): void
    {
        $seoMetaHeaders = [];
        $seoMetaHeader = PageSeoSetting::filterByAgency()->filterByDestination()->whereNull('seoable_id')->first() ?: new \stdClass();
        $socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByDestination()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMetaHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMetaHeaders                = $mapper->toArray($seoMetaHeader);
        }
        $this->redisService->set("destination-list-seo-meta-headers", $seoMetaHeaders);
    }

    public function seoMetaHeader($destination): void
    {
        $seoMetaHeader = $this->destinationService->seoMetaHeader($destination);
        $this->redisService->set("$destination->slug-seo-meta-header", $seoMetaHeader);
    }
    public function updateAssociatedTrip($trips = []){
        foreach($trips as $trip){
            $this->tripCacheService->updateCache($trip);
        }
    }
    public function resetCache($destination): void {
        $this->redisService->delete("trip-destination-$destination->slug");
        $this->redisService->delete("$destination->slug-seo-setting");
        $this->redisService->delete("$destination->slug-seo-social-setting");
        $this->redisService->delete("$destination->slug-galleries");
        $this->redisService->delete("$destination->slug-trips");
        $this->redisService->delete("$destination->slug-parent-destination");
        $this->redisService->delete("$destination->slug-child-destinations");
        $this->redisService->delete("$destination->slug-parent-trips-count");
        $this->redisService->delete("$destination->slug-trips-count");
        $this->redisService->delete("$destination->slug-default-image");
        $this->redisService->delete("destination-list");
        $this->redisService->delete("destination-list-seo-meta-headers");
        $this->redisService->delete("$destination->slug-seo-meta-header");
        $this->redisService->flushAll("homepage-destination-list");

        $this->seoMetaHeader($destination);
        $this->separateListRelations($destination);
        $this->seoMetaHeadersList();
    }
}
