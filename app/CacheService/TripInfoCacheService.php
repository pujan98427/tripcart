<?php

namespace App\CacheService;

use App\Models\TripInfo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripInfoCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripInfo::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripInfo.
     *
     * @param  $tripInfo
     * @return void
     */
    public function updateCache($tripInfo): void
    {
        $tripInfo = $tripInfo->load(['tripinfo.trip']);
        if ($trip = $tripInfo->tripinfo?->trip) {
            $this->tripCacheService->resetCache($trip);
        }
    }

    /**
     * Reset the cache for a given TripInfo.
     *
     * @param  $tripInfo
     * @return void
     */
    public function resetCache($tripInfo): void
    {
        $this->updateCache($tripInfo);
    }
}
