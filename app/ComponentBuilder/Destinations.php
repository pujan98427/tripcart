<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Repositories\DestinationRepository;
use Illuminate\Support\Facades\Blade;

class Destinations extends ComponentBuilder
{
    public function __construct(
        private readonly DestinationRepository $destinationRepository,
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $count = str_contains($userPageBlock->blockLayout->identifier,'two')?4:3;
        $destinations = $this->destinationRepository->getDestinations($this->userId,$count);
        $settings = $userPageBlock->settings;

        $seoDestinationSlug = $userPageBlock->user->seo->destination;
        $settings = $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $pageToRender = $userPageBlock->blockLayout->identifier;

        return Blade::render(
            'builder.' . $pageToRender,
            compact('destinations', 'settings', 'seoDestinationSlug', 'layout_settings','style_settings')
        );
    }
}
