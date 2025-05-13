<?php

namespace App\CacheService;

use App\Models\Faq;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class FaqCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected string $model = Faq::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given TripFaq.
     *
     * @param  $faq
     * @return void
     */
    public function updateCache($faq): void
    {
        $this->redisService->flushAll();
    }

    /**
     * Reset the cache for a given TripFaq.
     *
     * @param  $faq
     * @return void
     */
    public function resetCache($faq): void
    {
        $this->updateCache($faq);
    }
}
