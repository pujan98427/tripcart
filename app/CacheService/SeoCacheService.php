<?php

namespace App\CacheService;

use App\Models\Seo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class SeoCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $agencyCacheService;
    protected $model = Seo::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->agencyCacheService = new AgencyCacheService();
    }

    /**
     * Update the Redis cache for a given seo.
     *
     * @param $seo
     * @return void
     */
    public function updateCache($seo): void
    {
        $this->redisService->set('seo', $seo);
        $this->redisService->set('breadcrumb-settings', [
            'enabled' => $seo->is_breadcrumb_enabled,
            'separator' => $seo->breadcrumb_separator
        ]);
        $this->agencyCacheService->updateCache($seo->agency);
    }

    public function resetCache($seo): void {
        $this->redisService->delete('seo');
        $this->redisService->delete('breadcrumb-settings');
        $this->agencyCacheService->updateCache($seo->agency);
    }
}
