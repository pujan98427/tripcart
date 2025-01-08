<?php

namespace App\CacheService;

use App\Models\UserTripInfo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class UserTripInfoCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = UserTripInfo::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given UserTripInfo.
     *
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $tripInfo = $model->load(['trip']);
        if($trip = $tripInfo->trip){
            $this->tripCacheService->updateCache($trip);
        }
    }

    /**
     * Reset the cache for a given UserTripInfo.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $this->updateCache($model);
    }
}
