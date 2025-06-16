<?php

namespace App\CacheService;

use App\Http\Resources\ActivityIndexResource;
use App\Models\TripActivity;
use App\Services\Redis\Agency\RedisService;
use App\Services\Tour\TripActivityService;
use App\Traits\ValidatesClassName;

class TripActivityCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected RedisService $redisService;
    protected TripActivityService $activityService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripActivity::class;
    public function __construct()
    {
        parent::__construct();
        $this->redisService    = new RedisService();
        $this->activityService = new TripActivityService();
        $this->tripCacheService = new TripCacheService();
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
        $this->redisService->set("trip-activity-$activity->slug", $activity->load(["seoSetting", "seoSocialSetting.galleries"]));
        $this->redisService->set($activity->slug, $activity);
        $relations = $this->activityService->loadRelations($activity);
        $this->separateRelations($relations);

        //cache activity list also
        $this->cacheActivityList($activity->agency_id);
        $this->seoMetaHeader();
        $this->updateAssociatedTrip($relations->trips??[]);
        $this->updateActivitiseWithCount($activity->agency_id);
        $this->redisService->flushAll('homepage-activities-list');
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

    public function cacheActivityList($agency_id): void
    {
        $activities           = TripActivity::query()
            ->where('agency_id', $agency_id)
            ->where('is_active', 1)
            ->withCount(['trips' => function ($builder) {
                $builder->where(['is_active'=> true, 'is_published'=> true]);
            }])
            ->with([
                'galleries',
                'trips' => function ($query) {
                    $query->where(['is_active'=> true, 'is_published'=> true]);
                }
            ])->get();
        $this->redisService->set('trip-activities', $activities);
        $this->seoMetaHeader();
        $formatted_activities = ActivityIndexResource::collection($activities);
        $this->redisService->set('activities_listing', $formatted_activities);
    }

    public function updateAssociatedTrip($trips = []){
        foreach($trips as $trip){
            $this->tripCacheService->updateCache($trip);
        }
    }

    public function updateActivitiseWithCount($agencyId=''){
        if($agencyId){
            $activities = TripActivity::where('agency_id', $agencyId)->withCount(['trips' => function ($builder) {
                $builder->where('is_published', true);
            }])->get();
            $this->redisService->set('activities-with-count', $activities);
        }
    }

    public function resetCache($activity): void
    {
        $this->redisService->delete($activity->slug);
        $this->redisService->delete("$activity->slug-galleries");
        $this->redisService->delete("$activity->slug-trips");
        $this->redisService->delete("trip-activity-$activity->slug");
        $this->redisService->flushAll('homepage-activities-list');
        $this->seoMetaHeader();
        $this->cacheActivityList($activity->agency_id);
    }
}
