<?php

namespace App\CacheService;

use App\Http\Resources\Frontend\TripResource;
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
            $trip = (new TripResource($tourDetails))->resolve();
            $this->redisService->set($tour->slug, ['data' => $trip]);
            $this->separateRelations($tourDetails);
            $this->pagable($tour);
            $this->seoMetaHeader($tourDetails);
            $this->faqSchemas($tourDetails);
            $this->relatedTours($tour);
        } else {
            $this->resetCache($tour->slug);
        }
    }

    public function separateRelations($tour)
    {
        // $des = $tour->destinations;
        // dd($des->url);
        $this->redisService->set("$tour->slug-seo-setting", $tour->seoSetting);
        $this->redisService->set("$tour->slug-seo-social-setting", $tour->seoSocialSetting);
        $this->redisService->set("$tour->slug-faqs", $tour->faqs);
        $this->redisService->set("$tour->slug-galleries", $tour->galleries);
        $this->redisService->set("$tour->slug-map", $tour->map);
        $this->redisService->set("$tour->slug-itineraries", $tour->itineraries);
        $this->redisService->set("$tour->slug-include-excludes", $tour->include_excludes);
        $this->redisService->set("$tour->slug-prices", $tour->prices);
        $this->redisService->set("$tour->slug-cut-of-detail", $tour->cutOfDetail);
        $this->redisService->set("$tour->slug-destinations", $tour->destinations);
        $this->redisService->set("$tour->slug-activities", $tour->activities);
        $this->redisService->set("$tour->slug-difficulty-level", $tour->difficultyLevel);
        $this->redisService->set("$tour->slug-default-image", $tour->defaultImage);
        $this->redisService->set("$tour->slug-default-price", $tour->defaultPrice);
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
