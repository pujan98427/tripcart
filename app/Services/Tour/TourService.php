<?php

namespace App\Services\Tour;

use App\Http\Resources\DefaultSeoMapper;
use App\Http\Resources\SeoMapper;
use App\Models\Trip;
use App\Models\UserTripInfo;
use App\Models\CustomTripInfo;
use App\Services\Redis\Agency\RedisService;
use App\Traits\AgencyHomePage;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class TourService
{
    use AgencyHomePage;
    protected $redisService;

    public function __construct()
    {
        $this->redisService = new RedisService();
    }
    public function tripDetail(Trip $tour)
    {
        $prefix = Config::get('database.connections.' . \config('database.default') . '.prefix');

        return $tour->load([
            'seoSetting',
            'seoSocialSetting.galleries',
            'faqs.faqable',
            'faqs.faq',
            'galleries',
            'map.galleries',
            'itineraries.infos.itineraryInfo'=>function($query){
                $query->where('status',true);
            },
            'itineraries.galleries',
            'include_excludes',
            'prices' => function ($query) {
                $query->with(['groupDiscounts', 'tripPackage:id,slug', 'TripPriceCategory:id,label,slug']);
            },
            'cutOfDetail',
            'destinations.parentDestination',
            'activities',
            'difficultyLevel',
            'defaultImage.image',
            'defaultPrice',
            'customBookingLink',
            'ratingReviews',
            'packages.tripPrices' => function($query) use ($tour, $prefix) {
                $query->join('trip_price_categories', 'trip_prices.trip_price_category_id', '=', 'trip_price_categories.id')
                    ->select('trip_prices.*')
                    ->orderByRaw("CASE WHEN ${prefix}trip_prices.trip_price_category_id = ? THEN 1 ELSE 0 END DESC", [$tour['primary_trip_price_category_id'] ?? 0])
                    ->orderByDesc('trip_price_categories.created_at')
                    ->with('TripPriceCategory');
            },
            'packages.galleries',
            'predefinedIncludes'=>function($query){
                $query->orderBy('order');
            },
            'predefinedExcludes'=>function($query){
                $query->orderBy('order');
            },
            'customCategory.customTourCategory:id,title,icon',
            ]);
    }

    public function pagable(Trip $tour)
    {
        return [
            'id'   => $tour->id,
            'type' => Trip::class
        ];
    }

    public function seoMetaHeader($tour)
    {
        $seoMetaHeader  = $tour->seoSetting ?: new \stdClass();
        if ($tour->seoSetting) {
            $seoMetaHeader->socialSettings = $tour->seoSocialSetting;
            $mapper                        = new SeoMapper();
            $seoMetaHeaders                = $mapper->toArray($seoMetaHeader);
        } else {
            $mapper         = new DefaultSeoMapper();
            $seoMetaHeaders = $mapper->toArray($tour);
        }
        return $seoMetaHeaders;
    }

    public function faqSchemas($tour)
    {
        $faq_schemas = [];
        if ($tour->faqs->count()) {
            foreach ($tour->faqs as $faq) {
                if ($faq->faqable?->description) {
                    $answer        = strip_tags(data_get((json_decode($faq->faqable->description, true) ?? [])["blocks"],
                        "0.data.text"
                    ));
                    $faq_schemas[] = [
                        '@type'          => "Question",
                        'name'           => $faq->faqable->title,
                        'acceptedAnswer' => [
                            '@type' => "Answer",
                            'text'  => $answer
                        ],
                    ];
                }
            }
        }
        return $faq_schemas;
    }

    public function relatedTours($tour)
    {
        return Trip::query()
            ->with(['destinations', 'defaultImage.image', 'defaultPrice', 'difficultyLevel'])
            ->where([
                'initial_factory' => false,
                'is_active'       => true,
                'is_published'       => true,
                'agency_id'       => $tour->agency_id,
            ])
            ->whereHas('destinations', function ($query) use ($tour) {
                $query->whereIn('trip_destinations.id', $tour['destinations']->pluck('id'));
            })
//            ->whereNotIn('id', [$tour->id])
            ->limit(7)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function userTripInfo($tour)
    {
        $seo = $this->redisService->get('seo');
        $home_page_url = $this->redisService->get("home-page-url");
        if(!$home_page_url){
            $this->redisService->set('home-page-url', $this->useAgencyHomePage($tour->agency));
            $home_page_url = $this->redisService->get("home-page-url");
        }
        return UserTripInfo::with("infoable")->where('trip_id', $tour->id)->orderBy('order')->get()->map(function ($item) use ($tour, $seo, $home_page_url) {
            if ($item->infoable && $item->infoable->status) {
                return $this->getCustomizedTripInfoArr(
                    $item->infoable,
                    $item->value,
                    $tour,
                    $seo,
                    $home_page_url
                );
            }
        });
    }

    public function customTripInfo($tour)
    {
        $seo = $this->redisService->get('seo');
        $home_page_url = $this->redisService->get("home-page-url");
        if(!$home_page_url){
            $this->redisService->set('home-page-url', $this->useAgencyHomePage($tour->agency));
            $home_page_url = $this->redisService->get("home-page-url");
        }
        return CustomTripInfo::where('agency_id', $tour->agency_id)->whereStatus(true)->orderBy('order')->get()->map(function ($item) use (
            $tour,
            $seo,
            $home_page_url
        ) {
            return $this->getCustomizedTripInfoArr($item, $item->value, $tour, $seo, $home_page_url);
        });
    }

    /**
     * @param $item
     * @param $value
     * @param  mixed  $trip
     * @param $seo
     * @param  string  $home_page_url
     * @return array
     */
    function getCustomizedTripInfoArr($item, $value, mixed $trip, $seo, string $home_page_url): array
    {
        $difficultyLevel = $this->redisService->get("$trip[slug]-difficulty-level");
        return [
            'name'        => $item->name,
            'slug'        => $item->slug,
            'placeholder' => $item->placeholder,
            'type'        => $item->type,
            'tooltip'     => $item->name == 'Difficulty' ? ($difficultyLevel ? $difficultyLevel->description : null) : null,
            'icon'        => $item->name == 'Difficulty' ? ($difficultyLevel ? $difficultyLevel->icon : null) : $item->icon,
            'value'       => $value ?: $this->getTripInfo($item->name, $trip, $item->slug),
            'link'        => $this->getTripInfoLink($item->name, $trip, $seo, $home_page_url, $item->slug),
        ];
    }

    private function getTripInfo($type, $trip, $type_slug)
    {
        switch (true) {
            case $type == 'Duration'     || $type_slug == 'duration':
                return $trip['duration_value_day'] . ' ' . ($trip['duration_type'] == "Day" ? ($trip['duration_value_day'] > 1 ? translation('Days') : translation('Day')) : '');
//                return $trip['duration_value_day'] . ' ' . $trip['duration_type'] . ($trip['duration_value_day'] > 1 ? 's' : '');
                break;
            case $type == 'Age Range'   || $type_slug == 'age-range':
                return $trip['age_range'];
                break;
            case $type == 'Destination' || $type_slug == 'destination':
                $destinations = $this->redisService->get("$trip[slug]-destinations");
                return $destinations->pluck('name')->toArray();
                break;
            case $type == 'Activities'  || $type_slug == 'activities':
                $activities = $this->redisService->get("$trip[slug]-activities");
                return $activities->pluck('name')->toArray();
                break;
            case $type == 'Difficulty'   || $type_slug == 'difficulty':
                $difficultyLevel = $this->redisService->get("$trip[slug]-difficulty-level");
                return $difficultyLevel ? $difficultyLevel->title : null;
                break;
            case $type == 'Group Size' || $type_slug == 'group-size':
                $prices = $this->redisService->get("$trip[slug]-prices");
                return count($prices) ? [
                    $prices->first()->min_pax,
                    $prices->first()->max_pax ?: translation('Unlimited')
                ] : null;
                break;
            default:
                return null;
                break;
        }
    }

    private function getTripInfoLink($type, $trip, $seo, $home_page_url, $type_slug)
    {
        $destinations = $this->redisService->get("$trip[slug]-destinations");
        $activities = $this->redisService->get("$trip[slug]-activities");
        $difficultyLevel = $this->redisService->get("$trip[slug]-difficulty-level");
        return match (true) {
            ($type == 'Destination' || $type_slug == 'destination') => $destinations->map(function ($destination) use ($seo, $home_page_url) {
                return $this->getDestinationUrl($destination);
            }),
            ($type == 'Activities' || $type_slug == 'activities') => $activities->map(function ($activity) use ($seo, $home_page_url) {
                return $home_page_url . '/' . $seo->activity . '/' . $activity->slug . '/';
            }),
            ($type == 'Difficulty' || $type_slug == 'difficulty') => $difficultyLevel ? url($home_page_url . '/' . $seo->trip) . '?' . http_build_query(['difficulty' => $difficultyLevel->slug]) : '#',
            default => '#',
        };
    }

    public function getDestinationUrl($destination)
    {
        $seo = $this->redisService->get("seo");
        $seoDestination = data_get($seo, 'destination');
        if ($destination->parent_id) {
            $destinationSlug = $destination->parentDestination->slug;
            return "/$seoDestination/$destinationSlug/$destination->slug";
        }
        return "/$seoDestination/$destination->slug";
    }
}
