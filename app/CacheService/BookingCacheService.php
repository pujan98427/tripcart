<?php

namespace App\CacheService;

use App\Models\Booking;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class BookingCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = Booking::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given booking.
     *
     * @param  $model
     * @return void
     */
    public function updateCache($model): void
    {
        $bookingTrip = $model->load('trip');
        if ($bookingTrip->manually_completed_at && $bookingTrip->trip) {
            $this->tripCacheService->updateCache($bookingTrip->trip);
        }
    }

    /**
     * Reset the cache for a given booking.
     *
     * @param  $model
     * @return void
     */
    public function resetCache($model): void
    {
        $bookingTrip = $model->load('trip');
        if ($trip = $bookingTrip->trip) {
            $this->tripCacheService->resetCache($trip);
        }
    }
}
