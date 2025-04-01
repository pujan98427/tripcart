<?php

namespace App\CacheService;

use App\Models\CustomTripInfo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class CustomTripInfoCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected string $model = CustomTripInfo::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given CustomTripInfo.
     *
     * @param  $customInfo
     * @return void
     */
    public function updateCache($customInfo): void
    {
        \Log::info('updateCache FlushKey: '.$this->redisService->getKey());
        $this->redisService->flushAll();
    }


    /**
     * Reset the cache for a given CustomTripInfo.
     *
     * @param  $customInfo
     * @return void
     */
    public function resetCache($customInfo): void
    {
        \Log::info('resetCache FlushKey: '.$this->redisService->getKey());
        $this->redisService->flushAll();
    }
}
