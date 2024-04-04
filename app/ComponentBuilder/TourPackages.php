<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Repositories\TripRepository;
use Illuminate\Support\Facades\Blade;

class TourPackages extends ComponentBuilder
{
    public function __construct(
        private readonly TripRepository $tripRepository,
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $trips = $this->tripRepository->getTripsWithMostViews($this->userId);
        $settings = $userPageBlock->settings;

        $currency = $userPageBlock->user->agency->currency;
        $seoDestinationSlug = $userPageBlock->user->seo->destination;
        $seoTripSlug = $userPageBlock->user->seo->trip;
        $settings = $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $pageToRender = $userPageBlock->blockLayout->identifier;

        return Blade::render(
            'builder.' . $pageToRender,
            compact('trips', 'settings', 'seoDestinationSlug', 'seoTripSlug', 'currency','layout_settings','style_settings')
        );
    }
}
