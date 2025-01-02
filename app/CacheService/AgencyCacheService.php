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
        $agency = $agency->load(['countryDetails', 'agencyValues', "defaultOfManyMenu" => fn($q) => $q->with([
            'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
        ]), "seo"]);
        $this->redisService->set('agency', $agency);
    }

    public function resetCache($agency): void {}
}
