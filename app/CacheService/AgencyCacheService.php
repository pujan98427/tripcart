<?php

namespace App\CacheService;

use App\Models\Agency;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;
use Illuminate\Support\Facades\Log;

class AgencyCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $model = Agency::class;
    
    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given agency.
     *
     * @param $agency
     * @return void
     */
    public function updateCache($agency): void
    {
        $agency = $agency->load(['countryDetails', 'agencyValues']);
        $this->redisService->set('agency', $agency);
    }

    public function resetCache($agency): void {}
}
