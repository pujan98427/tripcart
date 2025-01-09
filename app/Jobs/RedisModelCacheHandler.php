<?php

namespace App\Jobs;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RedisModelCacheHandler
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    private bool $isDeleted;
    private mixed $model;

    /**
     * Create a new job instance.
     *
     * @param  mixed  $model  The model class (e.g., App\Models\Tour).
     */
    public function __construct(mixed $model, bool $isDeleted = false, bool $isSlugChanged = false)
    {
        $this->model         = $model;
        $this->isDeleted     = $isDeleted;
        $this->isSlugChanged = $isSlugChanged;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle($originalSlug = null): void
    {
        try {
            //get service base on model class
            $serviceClass = "App\CacheService\\".class_basename(get_class($this->model))."CacheService";
            $service      = new $serviceClass();
            if ($this->isDeleted) {
                $service->resetCache($this->model);
            } else {
                if ($this->isSlugChanged) {
                    $originalModel = (clone $this->model)->setRawAttributes($this->model->getOriginal(), true);
                    $service->resetCache($originalModel);
                }
                $service->updateCache($this->model);
            }

        } catch (\Exception $e) {
            Log::error("Error in RedisCacheHandler job: ".$e->getMessage());
        }
    }
}
