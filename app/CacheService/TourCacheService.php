<?php

namespace App\CacheService;

use App\Models\Trip;
use App\Services\Redis\Agency\RedisService;
use App\Services\Tour\TourService;
use Illuminate\Support\Facades\Log;

class TourCacheService
{
    protected $redisService;
    protected $tourService;

    public function __construct()
    {
        $this->redisService = new RedisService();
        $this->tourService = new TourService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param Trip $tour
     * @return void
     */
    public function updateCache(Trip $tour)
    {
        $tourDetails = $this->tourService->tripDetail($tour);
        if ($tourDetails) {
            $this->redisService->set($tour->slug, $tourDetails);
            $this->pagable($tour);
            $this->seoMetaHeader($tourDetails);
            $this->faqSchemas($tourDetails);
            $this->relatedTours($tourDetails);
        } else {
            $this->resetCache($tour->slug);
        }
    }

    public function pagable(Trip $tour)
    {
        $pagable = $this->tourService->pagable($tour);
        $this->redisService->set("$tour->slug-pagable", $pagable);
    }

    public function seoMetaHeader($tour)
    {
        $seoMetaHeader = $this->tourService->seoMetaHeader($tour);
        $this->redisService->set("$tour->slug-seo-meta-header", $seoMetaHeader);
    }
    
    public function faqSchemas($tour)
    {
        $faqSchemas = $this->tourService->faqSchemas($tour);
        $this->redisService->set("$tour->slug-faq-schemas", $faqSchemas);
    }
    
    public function relatedTours($tour)
    {
        $faqSchemas = $this->tourService->relatedTours($tour);
        $this->redisService->set("$tour->slug-related-tours", $faqSchemas);
    }

    public function resetCache($slug)
    {
        $this->redisService->delete($slug);
    }
}
