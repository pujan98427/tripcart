<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Repositories\TripRepository;
use Illuminate\Support\Facades\Blade;

class PopularPackages extends ComponentBuilder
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
        $pageToRender = $userPageBlock->blockLayout->identifier;

        return Blade::render(
            'builder.' . $pageToRender,
            compact('trips', 'settings', 'seoDestinationSlug', 'seoTripSlug', 'currency')
        );
    }
}
