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
    public function __construct(mixed $model, bool $isDeleted = false)
    {
        $this->model     = $model;
        $this->isDeleted = $isDeleted;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            //get service base on model class
            $serviceClass = "App\CacheService\\".class_basename(get_class($this->model))."CacheService";
            $service      = new $serviceClass();

            if ($this->isDeleted) {
                $service->resetCache($this->model);
            } else {
                $service->updateCache($this->model);
            }

        } catch (\Exception $e) {
            Log::error("Error in RedisCacheHandler job: ".$e->getMessage());
        }
    }
}
