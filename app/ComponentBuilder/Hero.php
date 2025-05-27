<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\Seo;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripPrice;
use App\Models\UserPageBlock;
use App\Repositories\TripRepository;
use App\Services\BuilderFrontendService;
use Illuminate\Support\Facades\Blade;
use App\Services\Redis\Client\RedisService;

class Hero extends ComponentBuilder
{
    public function __construct(
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $userSeo = Seo::select(['trip'])->where('agency_id', data_get($userPageBlock, 'agency_id'))->first();
        $userDestinations = TripDestination::select(['id','name', 'slug', 'parent_id', 'agency_id'])->where('agency_id', data_get($userPageBlock, 'agency_id'))->orderBy('parent_id')->get()->groupBy(function($item) {
            if ($item['parent_id'] != null && $item['parent_id'] != $item['id']) {
                return $item['parent_id'];
            } else {
                return $item['id'];
            }
        })->toArray();

        $userActivities = TripActivity::select(['name', 'slug', 'agency_id'])->where('agency_id', data_get($userPageBlock, 'agency_id'))->get()->toArray();

        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $thumbnail = BuilderFrontendService::getThumbnail($layout_settings);
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        $dateLists = generateMonthlyArray();

        $agency = agency();
        $redisService = new RedisService();
        $prices = $redisService->get('trip-prices');
        if (!$prices) {
            $prices = TripPrice::whereHas(
                'Trip',
                function ($query) use ($agency) {
                    $query->whereAgencyId($agency->id);
                    $query->where('is_published', true);
                }
            )
                ->selectRaw('MAX(CAST(selling_price AS DECIMAL(10, 2))) AS maxPrice, MIN(CAST(selling_price AS DECIMAL(10, 2))) AS minPrice')
                ->where('is_default', true)
                ->first();
            $redisService->set('trip-prices', $prices);
            $prices = $redisService->get('trip-prices');
        }
        $maxPrice = $prices->maxPrice * getExchangeRate();
        $endDuration = $redisService->get('end-duration');
        if (!$endDuration) {
            $endDuration = Trip::whereAgencyId($agency->id)->where('is_published', true)->where('type', 'multi day')->max('duration_value_day');
            $redisService->set('end-duration', $endDuration);
            $endDuration = intval($redisService->get('end-duration'));
            if ($endDuration == null) {
                $endDuration = 15;
            }
        }
        return Blade::render(
            'builder.' . $pageToRender,
            compact('layout_settings', 'style_settings','componentIndex', 'userDestinations', 'userActivities', 'userSeo','dateLists', 'thumbnail', 'maxPrice', 'endDuration')
        );
    }
}
