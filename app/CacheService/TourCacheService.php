<?php

namespace App\CacheService;

use App\Models\Trip;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Support\Facades\Log;

class TourCacheService
{
    protected $redisService;

    public function __construct()
    {
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param Trip $tour
     * @return void
     */
    public function updateCache(Trip $tour)
    {
        $this->redisService->set('tour', $tour);
    }

    /**
     * Remove the Redis cache for a given tour.
     *
     * @param Tour $tour
     * @return void
     */
    public function removeCache(Trip $tour)
    {
        
    }
}
