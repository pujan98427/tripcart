<?php

namespace App\Traits;

use App\Jobs\RedisCacheHandler;

trait Cacheable
{
    public static function bootCacheable(): void
    {
        static::created(function ($model) {
            (new RedisCacheHandler(get_class($model), $model->id))->handle();
        });

        static::updated(function ($model) {
            (new RedisCacheHandler(get_class($model), $model->id))->handle();
        });

        static::deleted(function ($model) {
            (new RedisCacheHandler(get_class($model), $model->id))->handle();
        });
    }
}
