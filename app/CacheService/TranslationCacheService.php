<?php

namespace App\CacheService;

use App\Models\Translation;
use App\Services\Redis\Agency\RedisService;
use App\Services\TranslationService;
use App\Traits\ValidatesClassName;

class TranslationCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected RedisService $redisService;
    protected TranslationService $translationService;
    protected string $model = Translation::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService    = new RedisService();
        $this->translationService = new TranslationService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param  $activity
     * @return void
     */
    public function updateCache($translation): void
    {
        $translation_data = $this->translationService->loadRelations();
        \Log::info($translation_data);
        $this->redisService->set('translations', $translation_data);
    }
    public function setCache($agency = null): void
    {
        $translation_data = $this->translationService->loadRelations($agency);
        $this->redisService->set('translations', $translation_data);
    }
    public function resetCache($translation): void
    {
        $this->redisService->delete('translations');

        $this->updateCache($translation);
    }
}
