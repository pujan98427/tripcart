<?php

namespace App\CacheService;

use App\Models\CustomTripInfo;
use App\Models\Trip;
use App\Models\UserTripInfo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class CustomTripInfoCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = CustomTripInfo::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given CustomTripInfo.
     *
     * @param  $customInfo
     * @return void
     */
    public function updateCache($customInfo): void
    {
        $this->redisService->flushAll();
        // // Retrieve the trip IDs associated with the given customInfo
        // $tripIDs = UserTripInfo::query()
        //     ->where([
        //         'infoable_type' => $this->model,
        //         'infoable_id' => $customInfo->id,
        //     ])
        //     ->pluck('trip_id')
        //     ->toArray();

        // // Fetch the trips for the retrieved IDs, filtered by the current agency
        // $trips = Trip::query()
        //     ->select('slug')
        //     ->whereIn('id', $tripIDs)
        //     ->where('agency_id', userAgency('id'))
        //     ->get();

        // // Reset cache for each retrieved trip
        // $trips->each(fn($trip) => $this->tripCacheService->resetCache($trip));
    }


    /**
     * Reset the cache for a given CustomTripInfo.
     *
     * @param  $customInfo
     * @return void
     */
    public function resetCache($customInfo): void
    {
        $this->updateCache($customInfo);
    }
}
