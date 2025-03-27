<?php

namespace App\CacheService;

use App\Models\Currency;
use App\Models\UserTripInfo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class CurrencyCacheService extends BaseCacheService
{
    use ValidatesClassName;

    protected RedisService $redisService;
    protected string $model = Currency::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    public function updateCache($model): void
    {
        $currency = $this->getCurrency();
        $this->redisService->set('currencies', $currency);
    }

    /**
     * CurrencyCacheService class handles caching of currency data.
     * 
     * This service is responsible for storing and retrieving currency
     * exchange rates and other related data to improve performance
     * and reduce the number of API calls.
     * 
     * @package App\CacheService
     */
    public function resetCache($userTripInfo): void
    {
        $this->redisService->delete('currencies');
    }

    private function getCurrency()
    {
        return Currency::all();
    }
}
