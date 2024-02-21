<?php

namespace App\Services;

define('URL_SEPARATOR', '/');

use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Traits\AgencyHomePage;
use URL;

class AgencyNavigationLinksService
{
    use AgencyHomePage;

    public function __construct(
        public string $domain
    ) {
    }

    public function trips(string $trip, int $userId): array
    {
        $links = [
            [
                'label' => 'All trips',
                'link' => $this->urlPath($this->useAgencyHomePage($this->domain) . URL_SEPARATOR . $trip)
            ]
        ];

        $trips = Trip::where('user_id', $userId)
            ->where('initial_factory', 0)
            ->where('is_active', 1)
            ->get(['name', 'slug']);

        $trips->each(function ($t) use (&$links, $trip) {
            $links[] = [
                'label' => $t->name,
                'link' => $this->urlPath($this->useAgencyHomePage($this->domain) . URL_SEPARATOR . $trip . URL_SEPARATOR . $t->slug)
            ];
        });


        return $links;
    }

    public function activities(string $activity, int $userId): array
    {
        $links = [
            [
                'label' => 'All activities',
                'link' => $this->urlPath($this->useAgencyHomePage($this->domain) . URL_SEPARATOR . $activity)
            ]
        ];

        $activities = TripActivity::where('user_id', $userId)
            ->where('is_active', 1)
            ->get(['name', 'slug']);

        $activities->each(function ($a) use (&$links, $activity) {
            $links[] = [
                'label' => $a->name,
                'link' => $this->urlPath($this->useAgencyHomePage($this->domain) . URL_SEPARATOR . $activity . URL_SEPARATOR . $a->slug)
            ];
        });

        return $links;
    }

    public function destinations(string $destination, int $userId): array
    {
        $links = [
            [
                'label' => 'All destinations',
                'link' => $this->urlPath($this->useAgencyHomePage($this->domain) . URL_SEPARATOR . $destination)
            ]
        ];

        $destinations = TripDestination::where('user_id', $userId)
            ->where('is_active', 1)
            ->get(['name', 'slug']);

        $destinations->each(function ($d) use (&$links, $destination) {
            $links[] = [
                'label' => $d->name,
                'links' => $this->urlPath($this->useAgencyHomePage($this->domain) . URL_SEPARATOR . $destination . URL_SEPARATOR . $d->slug)
            ];
        });

        return $links;
    }

    private function urlPath(string $url): string
    {
        $parsedUrl = parse_url($url);

        return $parsedUrl['path'];
    }
}
