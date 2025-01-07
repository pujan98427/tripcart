<?php

namespace App\CacheService;

use App\Models\TripHighlight;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class TripHighlightCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $tourService;
    protected $model = TripHighlight::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given highlight.
     *
     * @param $highlight
     * @return void
     */
    public function updateCache($highlight): void
    {
        $this->redisService->set('trip-highlight', $highlight);
    }

    public function resetCache($highlight): void
    {
        $this->redisService->delete('trip-highlight');
    }
}
