<?php

namespace App\CacheService;

use App\Models\TripPrice;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripPriceCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripPrice::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripPrice.
     *
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $tripPrice = $model->load('Trip');
        if ($tripPrice->Trip) {
            $this->tripCacheService->updateCache($tripPrice->Trip);            
        }
    }

    /**
     * Reset the cache for a given TripPrice.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $this->updateCache($model);
    }
}
