<?php

namespace App\CacheService;

use App\Models\TripBookingStatus;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripBookingStatusCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripBookingStatus::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripBookingStatus.
     *
     * @param  $tripBookingStatus
     * @return void
     */
    public function updateCache($tripBookingStatus): void
    {
        $tripBooking = $tripBookingStatus->load('trip');
        if ($tripBooking->trip) {
            $this->tripCacheService->updateCache($tripBooking->trip);
        }
    }

    /**
     * Reset the cache for a given TripBookingStatus.
     *
     * @param  $tripBookingStatus
     * @return void
     */
    public function resetCache($tripBookingStatus): void
    {
        $this->updateCache($tripBookingStatus);
    }
}
