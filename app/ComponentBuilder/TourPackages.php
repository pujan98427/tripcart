<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Repositories\TripRepository;
use App\Services\Redis\Client\RedisService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;

class TourPackages extends ComponentBuilder
{

    public function __construct(
        private readonly TripRepository $tripRepository,
        private readonly RedisService $redisService,
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $count = 3;
        $settings = $userPageBlock->settings;

        $agency = data_get($userPageBlock, 'agency');
        $currency = data_get($userPageBlock, 'agency.currency');
        $seoDestinationSlug = data_get($userPageBlock, 'seo.destination', 'destinations');
        $seoTripSlug = data_get($userPageBlock,'agency.seo.trip', 'tour');
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));

        $settings = json_decode(data_get($userPageBlock, 'settings'));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        if ($layout_settings && $layout_settings[2]) {
            $count = (int)$layout_settings[2]->value;
        }
        //cache to retrieve
        $trips = $this->redisService->get("homepage-tour-list-$componentIndex");
        if (!$trips) {
            if ($layout_settings && $layout_settings[3]) {
                $trips = [];
                if (!$trips) {
                    if ($layout_settings[3]->value=='tours_on_discount') {
                        $trips = $this->tripRepository->getTrips($this->userId,$count,'tours_on_discount');
                    }elseif ($layout_settings[3]->value=='latest_tours') {
                        $trips = $this->tripRepository->getTrips($this->userId,$count);
                    }else {
                        if($layout_settings[3]->trips_id && count($layout_settings[3]->trips_id) > 0){
                            $trip_ids = Arr::pluck($layout_settings[3]->trips_id, 'id');
                            $trips = $this->tripRepository->getTrips($this->userId,$count,'custom',$trip_ids);
                        }
                    }
                }
            }
            else {
                $trips = $this->tripRepository->getTrips($this->userId,$count);
            }
            $this->redisService->set("homepage-tour-list-$componentIndex", $trips);
            $trips = $this->redisService->get("homepage-tour-list-$componentIndex");
        }
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        $show_difficulty_level = $agency->custom_trip_infos->where('slug', 'difficulty')->first()?->status;
        $show_destination_info = $agency->custom_trip_infos->where('slug', 'destination')->first()?->status;
        //user page block id retrieve to make each builder component index unique
        $discountRoundOff = $agency->getValue('round_off_discount');
        return Blade::render(
            'builder.' . $pageToRender,
            compact('trips', 'settings', 'seoDestinationSlug', 'seoTripSlug', 'currency','layout_settings','style_settings','componentIndex', 'discountRoundOff', 'show_difficulty_level', 'show_destination_info')
        );
    }
}
