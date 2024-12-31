<?php

namespace App\CacheService;

abstract class BaseCacheService
{
    abstract public function updateCache($model): void;

    abstract public function resetCache($model): void;
}
