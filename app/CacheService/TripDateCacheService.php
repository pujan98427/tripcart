<?php

namespace App\CacheService;

use App\Models\TripDate;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripDateCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripDate::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripDate.
     *
     * @param  $tripDate
     * @return void
     */
    public function updateCache($tripDate): void
    {
        $tripDate = $tripDate->load('Trip');
        if ($tripDate->Trip) {
            $this->tripCacheService->resetCache($tripDate->Trip);
        }
    }

    /**
     * Reset the cache for a given TripDate.
     *
     * @param  $tripDate
     * @return void
     */
    public function resetCache($tripDate): void
    {
        $this->updateCache($tripDate);
    }
}
