<?php

namespace App\CacheService;

abstract class BaseCacheService
{
    public function __construct()
    {
        $this->validateClassName();
    }

    abstract public function updateCache($model): void;

    abstract public function resetCache($model): void;

    abstract public function validateClassName(): void;
}
