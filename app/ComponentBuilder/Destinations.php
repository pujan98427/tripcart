<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use Illuminate\Support\Arr;
use App\Models\UserPageBlock;
use App\Repositories\DestinationRepository;
use App\Services\Redis\Client\RedisService;
use Illuminate\Support\Facades\Blade;

class Destinations extends ComponentBuilder
{
    public function __construct(
        private readonly DestinationRepository $destinationRepository,
        private readonly RedisService $redisService,
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = $userPageBlock->settings;

        $seoDestinationSlug = data_get($userPageBlock, 'agency.seo.destination','destinations');
        $settings = json_decode(data_get($userPageBlock, 'settings', null));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        $destinations = $this->redisService->get("homepage-destination-list-$componentIndex");
        if (!$destinations) {
            if ($layout_settings && $layout_settings[3]->destinations_id) {
                $destination_ids = Arr::pluck($layout_settings[3]->destinations_id, 'id');
                $destinations = $this->destinationRepository->getDestinations($this->userId,$destination_ids);
            }
            else {
                $destinations = $this->destinationRepository->getDestinations($this->userId);
            }
            $this->redisService->set("homepage-destination-list-$componentIndex", $destinations);
        }
        $longImageIndex = [1];
        for ($i = 1; $i < ((count($destinations)/4)*2+1); $i++) {
            if ($i % 2 === 1) {
                $longImageIndex[] = $longImageIndex[$i - 1] + 3;
            } else {
                $longImageIndex[] = $longImageIndex[$i - 1] + 1;
            }
        }
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        return Blade::render(
            'builder.' . $pageToRender,
            compact('destinations', 'settings', 'seoDestinationSlug', 'layout_settings','style_settings','componentIndex', 'longImageIndex')
        );
    }
}
