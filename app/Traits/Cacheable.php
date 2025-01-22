<?php

namespace App\Traits;
use App\Jobs\RedisModelCacheHandler;

trait Cacheable
{
    public static function bootCacheable(): void
    {
        static::created(function ($model) {
            (new RedisModelCacheHandler($model))->handle();
        });

        static::updated(function ($model) {
//            check if model has slug attribute
            if (!array_key_exists('slug', $model->getAttributes())) {
                (new RedisModelCacheHandler($model))->handle();
            }
            // Check if the slug has changed
            $originalSlug = $model->getOriginal('slug');
            if ($originalSlug && $originalSlug !== $model->slug) {
                (new RedisModelCacheHandler($model, false, true))->handle($originalSlug);
            }
            (new RedisModelCacheHandler($model))->handle();
        });

        static::deleted(function ($model) {
            (new RedisModelCacheHandler($model, true))->handle();
        });
    }
}
