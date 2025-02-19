<?php

namespace App\CacheService;

use App\Models\TripMap;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripMapCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripMap::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripMap.
     *
     * @param  $tripMap
     * @return void
     */
    public function updateCache($tripMap): void
    {
        $tripMap = $tripMap->load('trip');
        if ($tripMap->trip) {
            $this->tripCacheService->updateCache($tripMap->trip);
        }
    }

    /**
     * Reset the cache for a given TripMap.
     *
     * @param  $tripMap
     * @return void
     */
    public function resetCache($tripMap): void
    {
        $this->updateCache($tripMap);
    }
}
