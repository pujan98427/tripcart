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
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $tripMap = $model->load('trip');
        if ($tripMap->trip) {
            $this->tripCacheService->updateCache($tripMap->trip);
        }
    }

    /**
     * Reset the cache for a given TripMap.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $this->updateCache($model);
    }
}
