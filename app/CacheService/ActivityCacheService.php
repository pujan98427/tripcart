<?php

namespace App\CacheService;

use App\Models\TripActivity;
use App\Services\Redis\Agency\RedisService;
use App\Services\Tour\ActivityService;

class ActivityCacheService
{
    protected RedisService $redisService;
    protected ActivityService $activityService;

    public function __construct()
    {
        $this->redisService    = new RedisService();
        $this->activityService = new ActivityService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param  TripActivity  $activity
     * @return void
     */
    public function updateCache(TripActivity $activity): void
    {
        $this->redisService->set($activity->slug, $activity);
        $relations = $this->activityService->loadRelations($activity);
        $this->separateRelations($relations);
    }

    public function separateRelations($activity): void
    {
        $this->redisService->set("$activity->slug-galleries", $activity->galleries);
        $this->redisService->set("$activity->slug-trips", $activity->trips);
    }

    public function seoMetaHeader(): void
    {
        $seoMetaHeader = $this->activityService->seoMetaHeader();
        $this->redisService->set("activities-seo-meta-header", $seoMetaHeader);
    }
}
