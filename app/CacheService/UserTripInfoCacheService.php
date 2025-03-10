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
     * @param  $userTripInfo
     * @return void
     */
    public function updateCache($userTripInfo): void
    {
        $this->redisService->flushAll();
        // $tripInfo = $userTripInfo->load(['trip']);
        // if($trip = $tripInfo->trip){
        //     $this->tripCacheService->resetCache($trip);
        // }
    }

    /**
     * Reset the cache for a given UserTripInfo.
     *
     * @param  $userTripInfo
     * @return void
     */
    public function resetCache($userTripInfo): void
    {
        $this->updateCache($userTripInfo);
    }
}
