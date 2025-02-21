<?php

namespace App\CacheService;

use App\Models\TripTimeSlot;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripTimeSlotCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripTimeSlot::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripTimeSlot.
     *
     * @param  $tripTimeSlot
     * @return void
     */
    public function updateCache($tripTimeSlot): void
    {
        $tripTimeSlot = $tripTimeSlot->load('trip');
        if ($tripTimeSlot->trip) {
            $this->tripCacheService->updateCache($tripTimeSlot->trip);
        }
    }

    /**
     * Reset the cache for a given TripTimeSlot.
     *
     * @param  $tripTimeSlot
     * @return void
     */
    public function resetCache($tripTimeSlot): void
    {
        $this->updateCache($tripTimeSlot);
    }
}
