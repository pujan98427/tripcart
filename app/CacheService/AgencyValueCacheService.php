<?php

namespace App\CacheService;

use App\Models\AgencyValue;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class AgencyValueCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $model = AgencyValue::class;
    private AgencyCacheService $agencyCacheService;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->agencyCacheService = new AgencyCacheService();
    }

    /**
     * Update the Redis cache for a given agency.
     *
     * @param $agencyValue
     * @return void
     */
    public function updateCache($agencyValue): void
    {
        if($agencyValue->agency){
            $this->agencyCacheService->updateCache($agencyValue->agency);
        }
    }
    public function resetCache($agencyValue): void {
        $this->updateCache($agencyValue->agency);
    }
}
