<?php

namespace App\CacheService;

use App\Mail\CustomForm;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class CustomFormCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $model = CustomForm::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
    }

    /**
     * Update the Redis cache for a given form.
     *
     * @param $form
     * @return void
     */
    public function updateCache($form): void {
        $this->resetCache($form);
    }

    public function resetCache($form): void {
        $this->redisService->delete("trip-inquiry-form");
        $this->redisService->delete("trip-sold-out-form");
    }
}
