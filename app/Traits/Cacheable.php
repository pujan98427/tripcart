<?php

namespace App\Traits;

use App\Jobs\RedisCacheHandler;
use App\Jobs\RedisModelCacheHandler;

trait Cacheable
{
    public static function bootCacheable(): void
    {
        static::created(function ($model) {
            (new RedisModelCacheHandler($model))->handle();
        });

        static::updated(function ($model) {
            (new RedisModelCacheHandler($model))->handle();
        });

        static::deleted(function ($model) {
            (new RedisModelCacheHandler($model, true))->handle();
        });
    }
}
