<?php

namespace App\CacheService;

use App\Http\Resources\Frontend\TripResource;
use App\Models\Trip;
use App\Models\TripPrice;
use App\Services\Redis\Agency\RedisService;
use App\Services\Tour\TourService;
use App\Services\TripDate\NextDepartureService;
use App\Traits\ValidatesClassName;
use Illuminate\Support\Facades\Log;

class TripCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $tourService;
    protected $model = Trip::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->tourService = new TourService();
    }

    /**
     * Update the Redis cache for a given tour.
     *
     * @param $tour
     * @return void
     */
    public function updateCache($tour): void
    {
        try {
            $this->redisService->flushAll("homepage-tour-list");
            $tourDetails = $this->tourService->tripDetail($tour);
            if ($tourDetails) {
                $trip = (new TripResource($tourDetails))->resolve();
                $this->redisService->set($tour->slug, $trip);
                $this->tripMinMaxPrice($tourDetails->agency_id);
                $this->nextDepartures($tourDetails);
                $this->separateRelations($tourDetails);
                $this->pagable($tour);
                $this->seoMetaHeader($tourDetails);
                $this->faqSchemas($tourDetails);
                $this->relatedTours($tour);
                $this->userTripInfo($tour);
                $this->customTripInfo($tour);
                $this->durationValueDay($tour->agency_id);
                $this->agencyTripPrice($tour->agency_id);
            }
        } catch (\Exception $e) {
            dd($e);
            $this->resetCache($tour);
        }
    }
    public function agencyTripPrice($agencyID = '')
    {
        if ($agencyID) {
            $prices = TripPrice::whereHas(
                'Trip',
                function ($query) use ($agencyID) {
                    $query->whereAgencyId($agencyID);
                    $query->where('is_published', true);
                }
            )
                ->selectRaw('MAX(CAST(selling_price AS DECIMAL(10, 2))) AS maxPrice, MIN(CAST(selling_price AS DECIMAL(10, 2))) AS minPrice')
                ->where('is_default', true)
                ->first();
            $this->redisService->set('trip-prices', $prices);
        }
    }
    public function nextDepartures($tour): void
    {
        $pricing   = $tour->prices->where('is_default', 1)->first();
        $dates = $pricing ? NextDepartureService::setDuration($tour->duration_value_day, $tour->duration_type)
            ->setBufferTime($tour->buffer_time)
            ->setTripSlug($tour->slug)
            ->queryDomain($tour->agency_id)
            ->setDefaultPriceCategoryId($pricing->trip_price_category_id)
            ->dates($tour->id, 3) : '';
        $this->redisService->set("$tour->slug-next-departures", $dates);
    }
    public function separateRelations($tour): void
    {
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

    public function pagable($tour): void
    {
        $pagable = $this->tourService->pagable($tour);
        $this->redisService->set("$tour->slug-pagable", $pagable);
    }

    public function seoMetaHeader($tour): void
    {
        $seoMetaHeader = $this->tourService->seoMetaHeader($tour);
        $this->redisService->set("$tour->slug-seo-meta-header", $seoMetaHeader);
    }

    public function faqSchemas($tour): void
    {
        $faqSchemas = $this->tourService->faqSchemas($tour);
        $this->redisService->set("$tour->slug-faq-schemas", $faqSchemas);
    }

    public function relatedTours($tour): void
    {
        $relatedTours = $this->tourService->relatedTours($tour);
        foreach ($relatedTours as $relatedTour) {
            $tours = $relatedTours
            ->where('id', '!=', $relatedTour->id)
            ->take(6);
            $this->redisService->set("$relatedTour->slug-related-tours", $tours);
        }
    }
    public function userTripInfo($tour): void
    {
        $userTripInfo = $this->tourService->userTripInfo($tour);
        $this->redisService->set("$tour->slug-user-trip-info", $userTripInfo);
    }
    public function customTripInfo($tour): void
    {
        $customTripInfo = $this->tourService->customTripInfo($tour);
        $this->redisService->set("$tour->slug-custom-trip-info", $customTripInfo);
    }
    public function durationValueDay($agency_id): void
    {
        $durations = Trip::query()
            ->where('agency_id', $agency_id)
            ->where('duration_value_day', '<>', null)
            ->where('is_published', true)
            ->select('duration_value_day')
            ->orderBy('duration_value_day')
            ->groupBy('duration_value_day')
            ->get()
            ->pluck('duration_value_day');
        $this->redisService->set("duration_days_value", $durations);
    }
    public function tripMinMaxPrice($agency_id): void
    {
        $prices = TripPrice::whereHas(
            'Trip',
            function ($query) use ($agency_id) {
                $query->whereAgencyId($agency_id);
                $query->where('is_published', true);
            }
        )
            ->selectRaw('MAX(CAST(selling_price AS DECIMAL(10, 2))) AS maxPrice, MIN(CAST(selling_price AS DECIMAL(10, 2))) AS minPrice')
            ->where('is_default', true)
            ->first();
        $this->redisService->set("trip-min-max-price", $prices);
    }
    public function resetCache($tour): void
    {
        $this->redisService->delete($tour->slug);
        $this->redisService->delete("$tour->slug-seo-setting");
        $this->redisService->delete("$tour->slug-seo-social-setting");
        $this->redisService->delete("$tour->slug-faqs");
        $this->redisService->delete("$tour->slug-galleries");
        $this->redisService->delete("$tour->slug-map");
        $this->redisService->delete("$tour->slug-itineraries");
        $this->redisService->delete("$tour->slug-include-excludes");
        $this->redisService->delete("$tour->slug-prices");
        $this->redisService->delete("$tour->slug-cut-of-detail");
        $this->redisService->delete("$tour->slug-destinations");
        $this->redisService->delete("$tour->slug-activities");
        $this->redisService->delete("$tour->slug-difficulty-level");
        $this->redisService->delete("$tour->slug-default-image");
        $this->redisService->delete("$tour->slug-default-price");
        $this->redisService->delete("$tour->slug-pagable");
        $this->redisService->delete("$tour->slug-seo-meta-header");
        $this->redisService->delete("$tour->slug-faq-schemas");
        $this->redisService->delete("$tour->slug-related-tours");
        $this->redisService->delete("$tour->slug-user-trip-info");
        $this->redisService->delete("$tour->slug-custom-trip-info");
        $this->redisService->delete("$tour->slug-next-departures");
        $this->redisService->delete("trip-min-max-price");
        $this->redisService->delete("trip-prices");
        $this->redisService->flushAll("homepage-tour-list");
    }
}
