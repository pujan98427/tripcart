<?php

namespace App\CacheService;

use App\Models\CustomBookingLink;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class CustomBookingLinkCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = CustomBookingLink::class;
    public function __construct()
    {
        parent::__construct();
        $this->redisService    = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param  $activity
     * @return void
     */
    public function updateCache($customBookingLink): void
    {
        $customBookingLink = $customBookingLink->load('trip');
        if ($trip = $customBookingLink->trip) {
            $this->tripCacheService->updateCache($trip);
        }
    }

    public function resetCache($customBookingLink): void
    {
        $customBookingLink = $customBookingLink->load('trip');
        if ($trip = $customBookingLink->trip) {
            $this->tripCacheService->resetCache($trip);
        }
    }
}
