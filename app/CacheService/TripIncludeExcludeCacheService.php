<?php

namespace App\CacheService;

use App\Models\TripIncludeExclude;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripIncludeExcludeCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripIncludeExclude::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripIncludeExclude.
     *
     * @param  $tripIncludeExclude
     * @return void
     */
    public function updateCache($tripIncludeExclude): void
    {
        $tripIncludeExclude = $tripIncludeExclude->load('trip');
        if ($tripIncludeExclude->trip) {
            $this->tripCacheService->updateCache($tripIncludeExclude->trip);
        }
    }

    /**
     * Reset the cache for a given TripIncludeExclude.
     *
     * @param  $tripIncludeExclude
     * @return void
     */
    public function resetCache($tripIncludeExclude): void
    {
        $this->updateCache($tripIncludeExclude);
    }
}
