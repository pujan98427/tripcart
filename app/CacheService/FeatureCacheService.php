<?php

namespace App\CacheService;

use App\Models\Feature;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class FeatureCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $model = Feature::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given feature.
     *
     * @param $feature
     * @return void
     */
    public function updateCache($feature): void
    {
        $this->resetCache($feature);
        $this->redisService->set('feature', $feature);
    }

    public function resetCache($feature): void {
        $this->redisService->delete('feature');
        $this->redisService->delete('custom-script');
    }
}
