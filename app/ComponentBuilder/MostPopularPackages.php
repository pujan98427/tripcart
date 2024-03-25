<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\PageComponent;
use App\Repositories\TripRepository;
use Illuminate\Support\Facades\Blade;

class MostPopularPackages extends ComponentBuilder
{
    public function __construct(
        private readonly TripRepository $tripRepository,
        private readonly int $userId
    ) {
    }

    public function renderPage(PageComponent $pageComponent): string
    {
        $trips = $this->tripRepository->getTripsWithMostViews($this->userId);
        $configs = $pageComponent->configs;

        $currency = $pageComponent->user->agency->currency;
        $seoDestinationSlug = $pageComponent->user->seo->destination;
        $seoTripSlug = $pageComponent->user->seo->trip;

        return Blade::render(
            'builder.most_popular_packages',
            compact('trips', 'configs', 'seoDestinationSlug', 'seoTripSlug', 'currency')
        );
    }
}
