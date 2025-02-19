<?php

namespace App\CacheService;

use App\Models\TripRoomSetting;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripRoomSettingCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripRoomSetting::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripRoomSetting.
     *
     * @param  $tripRoomSetting
     * @return void
     */
    public function updateCache($tripRoomSetting): void
    {
        $tripRoomSetting = $tripRoomSetting->load('trip');
        if ($tripRoomSetting->trip) {
            $this->tripCacheService->updateCache($tripRoomSetting->trip);
        }
    }

    /**
     * Reset the cache for a given TripRoomSetting.
     *
     * @param  $tripRoomSetting
     * @return void
     */
    public function resetCache($tripRoomSetting): void
    {
        $this->updateCache($tripRoomSetting);
    }
}
