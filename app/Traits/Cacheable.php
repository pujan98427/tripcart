<?php

namespace App\Traits;
use App\Jobs\RedisModelCacheHandler;
use Illuminate\Support\Facades\DB;

trait Cacheable
{
    public static function bootCacheable(): void
    {
        static::created(function ($model) {
            DB::afterCommit(function () use ($model) {
                if ($model->exists && $model->wasRecentlyCreated) {
                    (new RedisModelCacheHandler($model))->handle();
                }
            });
        });

        static::updated(function ($model) {
            DB::afterCommit(function () use ($model) {
                // Check if model has slug attribute
                if (!array_key_exists('slug', $model->getAttributes())) {
                    (new RedisModelCacheHandler($model))->handle();
                    return;
                }

                // Check if the slug has changed
                $originalSlug = $model->getOriginal('slug');
                if ($originalSlug && $originalSlug !== $model->slug) {
                    (new RedisModelCacheHandler($model, false, true))->handle($originalSlug);
                }

                (new RedisModelCacheHandler($model))->handle();
            });
        });

        static::deleted(function ($model) {
            DB::afterCommit(function () use ($model) {
                (new RedisModelCacheHandler($model, true))->handle();
            });
        });
    }
}
