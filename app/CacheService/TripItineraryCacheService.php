<?php

namespace App\CacheService;

use App\Models\TripItinerary;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripItineraryCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripItinerary::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripItinerary.
     *
     * @param  $tripItinerary
     * @return void
     */
    public function updateCache($tripItinerary): void
    {
        $tripItinerary = $tripItinerary->load('trip');
        if ($tripItinerary->trip) {
            $this->tripCacheService->updateCache($tripItinerary->trip);
        }
    }

    /**
     * Reset the cache for a given TripItinerary.
     *
     * @param  $tripItinerary
     * @return void
     */
    public function resetCache($tripItinerary): void
    {
        $this->updateCache($tripItinerary);
    }
}
