<?php

namespace App\CacheService;

use App\Models\TripExtraService;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripExtraServiceCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripExtraService::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripExtraService.
     *
     * @param  $tripExtraService
     * @return void
     */
    public function updateCache($tripExtraService): void
    {
        $tripExtraService = $tripExtraService->load('trip');
        if ($tripExtraService->trip) {
            $this->tripCacheService->updateCache($tripExtraService->trip);
        }
    }

    /**
     * Reset the cache for a given TripExtraService.
     *
     * @param  $tripExtraService
     * @return void
     */
    public function resetCache($tripExtraService): void
    {
        $this->updateCache($tripExtraService);
    }
}
