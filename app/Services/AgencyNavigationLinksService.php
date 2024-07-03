<?php

namespace App\Services;

define('URL_SEPARATOR', '/');

use App\Models\BlogPage;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Traits\AgencyHomePage;

class AgencyNavigationLinksService
{
    use AgencyHomePage;

    /**
     * Generate navigation links for tours.
     *
     * @param string $trip
     * @param integer $userId
     * @return array
     */
    public function trips(string $trip, int $userId): array
    {
        $links = [
            [
                'label' => 'Tours',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $trip),
                'gid' => ':id/trip'
            ]
        ];

        $trips = Trip::where('user_id', $userId)
            ->where('initial_factory', 0)
            ->where('is_published', 1)
            ->where('agency_id', userAgency('id'))
            ->where('is_active', 1)
            ->get(['name', 'slug', 'id']);

        $trips->each(function ($t) use (&$links, $trip) {
            $links[] = [
                'label' => $t->name,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $trip . URL_SEPARATOR . $t->slug),
                'gid' => ':id/trip/' . $t->id
            ];
        });


        return $links;
    }

    /**
     * Generate navigation links for activities.
     *
     * @param string $activity
     * @param integer $userId
     * @return array
     */
    public function activities(string $activity, int $userId): array
    {
        $links = [
            [
                'label' => 'Activities',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $activity),
                'gid' => ':id/activity'
            ]
        ];

        $activities = TripActivity::where('user_id', $userId)
            ->where('agency_id', userAgency('id'))
            ->where('is_active', 1)
            ->get(['name', 'slug', 'id']);

        $activities->each(function ($a) use (&$links, $activity) {
            $links[] = [
                'label' => $a->name,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $activity . URL_SEPARATOR . $a->slug),
                'gid' => ':id/activity/' . $a->id
            ];
        });

        return $links;
    }

    /**
     * Generate navigation links for destinations.
     *
     * @param string $destination
     * @param integer $userId
     * @return array
     */
    public function destinations(string $destination, int $userId): array
    {
        $links = [
            [
                'label' => 'Destinations',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $destination),
                'gid' => ':id/destination'
            ]
        ];

        $destinations = TripDestination::where('user_id', $userId)
            ->where('agency_id', userAgency('id'))
            ->where('is_active', 1)
            ->get(['name', 'slug', 'id', 'parent_id']);

        $destinations->each(function ($d) use (&$links, $destination) {
            $links[] = [
                'label' => $d->name,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $destination . URL_SEPARATOR . $d->slug),
                'gid' => ':id/destination/' . $d->id,
                'hasParent' => (bool)$d->parent_id,
            ];
        });

        return $links;
    }

    public function postCategories(string $category, int $userId): array
    {
        $links = [
            [
                'label' => 'Post Category List',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $category),
                'gid' => ':id/categories'
            ]
        ];
        $postCategories = PostCategory::where('user_id', $userId)
            ->where('status', 1)
            ->get(['title', 'slug', 'id', 'parent_id']);

        $postCategories->each(function ($d) use (&$links, $category) {
            $links[] = [
                'label' => $d->title,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $category . URL_SEPARATOR . $d->slug),
                'gid' => ':id/categories/' . $d->id,
                'hasParent' => (bool)$d->parent_id,
            ];
        });

        return $links;
    }

    public function posts(string $post, int $userId): array
    {
        $links = [
            [
                'label' => 'Post List',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $post),
                'gid' => ':id/post'
            ]
        ];

        $posts = Post::where('user_id', $userId)
            ->where('published', 1)
            ->get(['title', 'slug', 'id']);

        $posts->each(function ($d) use (&$links, $post) {
            $links[] = [
                'label' => $d->title,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $post . URL_SEPARATOR . $d->slug),
                'gid' => ':id/post/' . $d->id,
                'hasParent' => (bool)$d->parent_id,
            ];
        });

        return $links;
    }

    public function pages(string $page, int $userId): array
    {
        $pages = BlogPage::where('user_id', $userId)
            ->where('published', 1)
            ->get(['title', 'slug', 'id']);

        $pages->each(function ($d) use (&$links, $page) {
            $links[] = [
                'label' => $d->title,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $page . URL_SEPARATOR . $d->slug),
                'gid' => ':id/destination/' . $d->id,
                'hasParent' => (bool)$d->parent_id,
            ];
        });

        return $links;
    }

    /**
     * Return path from the URI.
     *
     * @param string $url
     * @return string
     */
    public function urlPath(string $url): string
    {
        $parsedUrl = parse_url($url);

        return $parsedUrl['path'];
    }
}
