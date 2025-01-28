<?php

namespace App\CacheService;

use App\Models\DifficultyLevel;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;

class DifficultyLevelCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected RedisService $redisService;
    protected string $model = DifficultyLevel::class;
    public function __construct()
    {
        parent::__construct();
        $this->redisService    = new RedisService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param  $defficultyLevel
     * @return void
     */
    public function updateCacheByAgency($agency_id): void
    {
        $defficultyLevels = DifficultyLevel::select('id', 'title', 'slug', 'icon', 'description')
            ->withCount(['trips' => function ($builder) {
                $builder->where(['is_active'=> true, 'is_published'=> true]);
            }])->where(['agency_id' => $agency_id])->get();
        $this->redisService->set("defficulty-levels", $defficultyLevels);
    }
    public function updateCacheBySlug($agency_id, $slug): void
    {
        $defficultyLevel = DifficultyLevel::select('id', 'title', 'slug', 'icon', 'description')
            ->withCount(['trips' => function ($builder) {
                $builder->where(['is_active'=> true, 'is_published'=> true]);
            }])
            ->where(['agency_id' => $agency_id, 'slug' => $slug])->first();
        $this->updateCache($defficultyLevel);
    }
    public function updateCache($defficultyLevel): void
    {
        $this->redisService->set("$defficultyLevel->slug-defficulty-level", $defficultyLevel);
        $defficultyLevels = DifficultyLevel::select('id', 'title', 'slug', 'icon', 'description')
            ->withCount(['trips' => function ($builder) {
                $builder->where(['is_active'=> true, 'is_published'=> true]);
            }])
            ->where(['agency_id' => $defficultyLevel->agency_id])->get();
        $this->redisService->set("defficulty-levels", $defficultyLevels);
    }

    public function resetCache($defficultyLevel): void
    {
        $this->redisService->delete("defficulty-levels");
    }
}
