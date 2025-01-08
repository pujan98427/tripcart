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
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $tripDate = $model->load('Trip');
        if ($tripDate->Trip) {
            $this->tripCacheService->updateCache($tripDate->Trip);
        }
    }

    /**
     * Reset the cache for a given TripDate.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $this->updateCache($model);
    }
}
