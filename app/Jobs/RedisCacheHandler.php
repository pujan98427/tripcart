<?php

namespace App\Jobs;

use App\CacheService\TripActivityCacheService;
use App\CacheService\DestinationCacheService;
use App\CacheService\TourCacheService;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RedisCacheHandler
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public string $modelClass;
    public mixed $identifier;

    /**
     * Create a new job instance.
     *
     * @param string $modelClass The model class (e.g., App\Models\Tour).
     * @param mixed $identifier ID or slug to identify the record.
     */
    public function __construct(string $modelClass, mixed $identifier)
    {
        $this->modelClass = $modelClass;
        $this->identifier = $identifier;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            // Check if the model class exists
            if (!class_exists($this->modelClass)) {
                Log::error("Model class {$this->modelClass} does not exist.");
                return;
            }

            $modelInstance = $this->modelClass::where(
                is_numeric($this->identifier) ? 'id' : 'slug',
                $this->identifier
            )->first();

            if (!$modelInstance) {
                Log::warning("No record found for {$this->modelClass} with identifier {$this->identifier}.");
                return;
            }

            // Handle specific logic for each model
            switch ($this->modelClass) {
                case Trip::class:
                    $this->updateTourRedisCache($modelInstance);
                    break;
                case TripActivity::class:
                    $this->updateActivityRedisCache($modelInstance);
                    break;
                case TripDestination::class:
                    $this->updateDestinationRedisCache($modelInstance);
                    break;
                default:
                    Log::info("No Redis cache logic defined for {$this->modelClass}.");
            }
        } catch (\Exception $e) {
            Log::error("Error in RedisCacheHandler job: " . $e->getMessage());
        }
    }

    /**
     * Update Redis cache for the Trip model.
     *
     * @param \App\Models\Trip $tour
     */
    protected function updateTourRedisCache($tour)
    {
        $service = new TourCacheService();
        $service->updateCache($tour);
    }

    /**
     * Update Redis cache for the activity model.
     *
     * @param  TripActivity  $activity
     */
    protected function updateActivityRedisCache(TripActivity $activity): void
    {
        $service = new TripActivityCacheService();
        $service->updateCache($activity);
    }

    /**
     * Update Redis cache for the TripDestination model.
     *
     * @param \App\Models\TripDestination $tour
     */
    protected function updateDestinationRedisCache($destination)
    {
        $service = new DestinationCacheService();
        $service->updateCache($destination);
    }
}
