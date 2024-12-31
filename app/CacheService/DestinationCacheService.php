<?php

namespace App\CacheService;

use App\Models\TripDestination;
use App\Services\Redis\Agency\RedisService;
use App\Services\Destination\DestinationService;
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
            $this->pagable($destinationDetails);
            $this->seoMetaHeader($destinationDetails);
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
    
    public function pagable(TripDestination $destination)
    {
        $pagable = $this->destinationService->pagable($destination);
        $this->redisService->set("$destination->slug-pagable", $pagable);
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
