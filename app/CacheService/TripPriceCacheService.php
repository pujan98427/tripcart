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
     * @param  $tripPrice
     * @return void
     */
    public function updateCache($tripPrice): void
    {
        $tripPrice = $tripPrice->load('Trip');
        if ($tripPrice->Trip) {
            $this->tripCacheService->updateCache($tripPrice->Trip);            
        }
    }

    /**
     * Reset the cache for a given TripPrice.
     *
     * @param  $tripPrice
     * @return void
     */
    public function resetCache($tripPrice): void
    {
        $this->updateCache($tripPrice);
    }
}
