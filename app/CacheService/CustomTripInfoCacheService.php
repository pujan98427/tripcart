<?php

namespace App\CacheService;

use App\Models\CustomTripInfo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class CustomTripInfoCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = CustomTripInfo::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given CustomTripInfo.
     *
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $customTripInfo = $model->load(['tripinfo.trip']);
        if ($trip = $customTripInfo->tripinfo?->trip) {
            $this->tripCacheService->updateCache($trip);
        }
    }

    /**
     * Reset the cache for a given CustomTripInfo.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $this->updateCache($model);
    }
}
