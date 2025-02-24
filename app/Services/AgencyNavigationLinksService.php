<?php

namespace App\Services;

define('URL_SEPARATOR', '/');

use App\Models\BlogPage;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Seo;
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
     * @return array
     */
    public function trips(string | null $trip): array
    {
        $links = [
            [
                'label' => 'Tours',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $trip),
                'gid' => ':id/tour'
            ]
        ];

        $trips = Trip::query()
            ->where('initial_factory', 0)
            ->where('is_published', 1)
            ->where('agency_id', userAgency('id'))
            ->where('is_active', 1)
            ->get(['name', 'slug', 'id', 'duration_value_day', 'duration_type']);

        $trips->each(function ($t) use (&$links, $trip) {
            $pluralizedDuration = $t->duration_value_day > 1 ? 's' : '';
            $links[] = [
                'label' => "{$t->name} ({$t->duration_value_day} {$t->duration_type}${pluralizedDuration})",
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $trip . URL_SEPARATOR . $t->slug),
                'gid' => ':id/trip/' . $t->id,
            ];
        });


        return $links;
    }

    /**
     * Generate navigation links for activities.
     *
     * @param string $activity
     * @return array
     */
    public function activities(string | null $activity): array
    {
        $links = [
            [
                'label' => 'Activities',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $activity),
                'gid' => ':id/activity'
            ]
        ];

        $activities = TripActivity::query()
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
     * @return array
     */
    public function destinations(string | null $destination): array
    {
        $links = [
            [
                'label' => 'Destinations',
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $destination),
                'gid' => ':id/destination'
            ]
        ];

        $destinations = TripDestination::query()
            ->where('agency_id', userAgency('id'))
            ->where('is_active', 1)
            ->where('parent_id', null)
            ->get(['name', 'slug', 'id', 'parent_id']);

        $destinations->each(function ($d) use (&$links, $destination) {
            $links[] = [
                'label' => $d->name,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $destination . URL_SEPARATOR . $d->slug),
                'gid' => ':id/destination/' . $d->id,
                'hasParent' => (bool)$d->parent_id,
            ];
            if ($d->childDestinations->count() > 0){
                $d->childDestinations->each(function($c) use(&$links, $destination, $d){
                    $links[] = [
                        'label' => $c->name,
                        'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $destination . URL_SEPARATOR . $d->slug . URL_SEPARATOR . $c->slug),
                        'gid' => ':id/destination/'.$d->id. '/' . $c->id,
                        'hasParent' => (bool)$c->parent_id,
                    ];
                });
            }
        });

        return $links;
    }

    public function postCategories(string | null $category): array
    {
        $postCategories = PostCategory::query()
            ->where('agency_id', userAgency('id'))
            ->where('status', 1)
            ->where('parent_id', null)
            ->get(['title', 'slug', 'id', 'parent_id']);

        $links =[];
        $postCategories->each(function ($p) use (&$links, $category) {
            $links[] = [
                'label' => $p->title,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $category . URL_SEPARATOR . $p->slug),
                'gid' => ':id/category/' . $p->id,
                'hasParent' => (bool)$p->parent_id,
            ];
            if ($p->childPostCategories->count() > 0){
                $p->childPostCategories->each(function($c) use(&$links, $category, $p){
                    $links[] = [
                        'label' => $c->title,
                        'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $category . URL_SEPARATOR . $p->slug . URL_SEPARATOR . $c->slug),
                        'gid' => ':id/category/'.$p->id. '/' . $c->id,
                        'hasParent' => (bool)$c->parent_id,
                    ];
                });
            }
        });

        return $links;
    }

    public function posts(string | null $post): array
    {
       $links = [
           [
               'label' => 'Blog',
               'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $post),
               'gid' => ':id/post'
           ]
       ];

        $posts = Post::query()
            ->where('agency_id', userAgency('id'))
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

    public function pages(): array
    {
        $pages = BlogPage::query()
            ->where('agency_id', userAgency('id'))
            ->where('published', 1)
            ->get(['title', 'slug', 'id']);

        $pages->each(function ($d) use (&$links) {
            $links[] = [
                'label' => $d->title,
                'link' => $this->urlPath($this->useAgencyHomePage() . URL_SEPARATOR . $d->slug),
                'gid' => ':id/page/' . $d->id,
                'hasParent' => (bool)$d->parent_id,
            ];
        });
        $agencySeo = Seo::where('agency_id',userAgency('id'))->first();
        $links[] = [
            'label' => 'Account',
            'link' => "/$agencySeo->client_account",
            'gid' => ":id/client/$agencySeo->id",
            'hasParent' => false,
        ];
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

        return $parsedUrl['path'] ?? "";
    }
}
