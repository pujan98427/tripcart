<?php

namespace App\CacheService;

use App\Http\Resources\ActivityIndexResource;
use App\Models\TripActivity;
use App\Services\Redis\Agency\RedisService;
use App\Services\Tour\TripActivityService;

class TripActivityCacheService extends BaseCacheService
{
    protected RedisService $redisService;
    protected TripActivityService $activityService;
    protected $model = TripActivity::class;
    public function __construct()
    {
        $this->redisService    = new RedisService();
        $this->activityService = new TripActivityService();
        $this->setClassName();
    }

    protected function setClassName(): void
    {
        $modelName = class_basename($this->model);
        $className = $modelName . 'CacheService';
        if (get_class($this) !== "App\\CacheService\\$className") {
            throw new \Exception("Class name must be $className");
        }
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param  $activity
     * @return void
     */
    public function updateCache($activity): void
    {
        //cache activity details
        $this->redisService->set($activity->slug, $activity);
        $relations = $this->activityService->loadRelations($activity);
        $this->separateRelations($relations);

        //cache activity list also
        $this->cacheActivityList($activity);
        $this->seoMetaHeader();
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

    private function cacheActivityList($activity): void
    {
        $activities           = TripActivity::query()
            ->where('agency_id', $activity->agency_id)
            ->where('is_active', 1)
            ->with([
                'galleries',
                'trips' => function ($query) {
                    $query->where('is_active', 1);
                }
            ])->get();
        $formatted_activities = ActivityIndexResource::collection($activities);
        $this->redisService->set('activities_listing', $formatted_activities);
    }

    public function resetCache($activity): void
    {
        $this->redisService->delete($activity->slug);
        $this->redisService->delete("$activity->slug-galleries");
        $this->redisService->delete("$activity->slug-trips");

        $this->seoMetaHeader();
        $this->cacheActivityList($activity);
    }
}
