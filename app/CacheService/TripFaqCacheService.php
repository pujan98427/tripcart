<?php

namespace App\CacheService;

use App\Models\TripFaq;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripFaqCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected TripCacheService $tripCacheService;
    protected string $model = TripFaq::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tripCacheService = new TripCacheService();
    }

    /**
     * Update the Redis cache for a given TripFaq.
     *
     * @param  $tripFaq
     * @return void
     */
    public function updateCache($tripFaq): void
    {
        $tripFaq = $tripFaq->load('trip');
        if ($tripFaq->trip) {
            $this->tripCacheService->updateCache($tripFaq->trip);
        }
    }

    /**
     * Reset the cache for a given TripFaq.
     *
     * @param  $tripFaq
     * @return void
     */
    public function resetCache($tripFaq): void
    {
        $this->updateCache($tripFaq);
    }
}
