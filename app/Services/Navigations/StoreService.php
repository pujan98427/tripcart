<?php

namespace App\Services\Navigations;

use App\Models\Agency;
use App\Models\AgencyNavigationMenu;
use App\Models\BlogPage;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;

class StoreService
{
    public function __construct(
        public int $navId,
        public array $items
    ) {
    }

    /**
     * Store agency navigation menu
     *
     * @return void
     */
    public function store()
    {
        foreach ($this->items as $item) {
            $hasChildren  = $this->itemHasChildren($item);
            $item['gid']  = $item['gid'] ?? ':id/home';
            $paths        = $this->explodeGid($item['gid']);
            $isCollection = count($paths) < 3;

            // Remove existing page link if custom link is available
            if (isset($item['custom_link']) and !blank($item['custom_link'])) {
                $item['link'] = null;
            }
            $menu = AgencyNavigationMenu::create(
                array_merge(
                    [
                        'agency_navigation_id' => $this->navId,
                        'parent_id'            => null,
                        'name'                 => $item['name'],
                        'general_id'           => $item['gid'],
                        'initial_slug'         => $item['link'],
                        'has_children'         => $hasChildren > 0,
                        'is_collection'        => $isCollection,
                        'custom_link'          => isset($item['custom_link']) 
                                                    ? ($item['custom_link'] === '#'
                                                        ? '#'
                                                        : (filter_var($item['custom_link'], FILTER_VALIDATE_URL) 
                                                            ? (preg_match('/^http:\/\//', $item['custom_link']) 
                                                            ? 'https://' . substr($item['custom_link'], 7)  // Replace http:// with https://
                                                            : $item['custom_link'])
                                                        : 'https://' . $item['custom_link']))
                                                    : null,
                    ],
                    $this->resourceProvider($paths[1], count($paths) > 2 ? $paths[2] : null, $item['link'])
                )
            );

            if ($hasChildren) {
                foreach ($item['links'] as $secondMenu) {
                    $hasChildren       = $this->itemHasChildren($secondMenu);
                    $secondMenu['gid'] = $secondMenu['gid'] ?? ':id/home';
                    $paths             = $this->explodeGid($secondMenu['gid']);
                    $isCollection      = count($paths) < 3;

                    if (isset($secondMenu['custom_link']) and !blank($secondMenu['custom_link'])) {
                        $secondMenu['link'] = null;
                    }
                    $secondMenuLink = AgencyNavigationMenu::create(
                        array_merge(
                            [
                                'agency_navigation_id' => $this->navId,
                                'parent_id'            => $menu->id,
                                'name'                 => $secondMenu['name'],
                                'general_id'           => $secondMenu['gid'],
                                'initial_slug'         => $secondMenu['link'],
                                'has_children'         => $hasChildren > 0,
                                'is_collection'        => $isCollection,
                                'custom_link'          => isset($secondMenu['custom_link']) 
                                                            ? ($secondMenu['custom_link'] === '#'
                                                                ? '#'
                                                                : (filter_var($secondMenu['custom_link'], FILTER_VALIDATE_URL) 
                                                                    ? (preg_match('/^http:\/\//', $secondMenu['custom_link']) 
                                                                    ? 'https://' . substr($secondMenu['custom_link'], 7)  // Replace http:// with https://
                                                                    : $secondMenu['custom_link'])
                                                                : 'https://' . $secondMenu['custom_link']))
                                                            : null,
                            ],
                            $this->resourceProvider($paths[1], count($paths) > 2 ? $paths[2] : null, $item['link'])
                        )
                    );

                    if ($hasChildren) {
                        foreach ($secondMenu['links'] as $lastMenu) {
                            $hasChildren     = $this->itemHasChildren($lastMenu);
                            $lastMenu['gid'] = $lastMenu['gid'] ?? ':id/home';
                            $paths           = $this->explodeGid($lastMenu['gid']);
                            $isCollection    = count($paths) < 3;

                            if ($hasChildren) {
                                throw new \Exception('Menu cannot have more than 3 levels');
                            }
                            if (isset($lastMenu['custom_link']) and !blank($lastMenu['custom_link'])) {
                                $lastMenu['link'] = null;
                            }
                            AgencyNavigationMenu::create(
                                array_merge(
                                    [
                                        'agency_navigation_id' => $this->navId,
                                        'parent_id'            => $secondMenuLink->id,
                                        'name'                 => $lastMenu['name'],
                                        'general_id'           => $lastMenu['gid'],
                                        'initial_slug'         => $lastMenu['link'],
                                        'has_children'         => $hasChildren > 0,
                                        'is_collection'        => $isCollection,
                                        'custom_link'          => isset($lastMenu['custom_link']) 
                                                                    ? ($lastMenu['custom_link'] === '#'
                                                                        ? '#'
                                                                        : (filter_var($lastMenu['custom_link'], FILTER_VALIDATE_URL) 
                                                                            ? (preg_match('/^http:\/\//', $lastMenu['custom_link']) 
                                                                            ? 'https://' . substr($lastMenu['custom_link'], 7)  // Replace http:// with https://
                                                                            : $lastMenu['custom_link'])
                                                                        : 'https://' . $lastMenu['custom_link']))
                                                                    : null,
                                    ],
                                    $this->resourceProvider($paths[1], count($paths) > 2 ? $paths[2] : null,
                                        $item['link'])
                                )
                            );
                        }
                    }
                }
            }

        }

    }

    /**
     * Check whether the menu has submenu.
     *
     * @param  array  $item
     * @return integer
     */
    private function itemHasChildren(array $item): int
    {
        return count($item['links']);
    }

    /**
     * Explodes a given string by the forward slash character ("/").
     *
     * @param  string  $gid
     * @return array
     */
    private function explodeGid(string $gid): array
    {
        return explode('/', $gid);
    }

    /**
     * Provides the resource array containing resource type and id.
     *
     * @param  string  $type
     * @param  string|null  $id
     * @param  string|null  $awayLink
     * @return array
     */
    private function resourceProvider(string $type, ?string $id = null, ?string $awayLink = null): array
    {
        if ('home' === $type) {
            return [
                'resource_type' => Agency::class,
                'resource_id'   => $id ? (int) $id : null
            ];
        }

        if ('trip' === $type) {
            return [
                'resource_type' => Trip::class,
                'resource_id'   => $id ? (int) $id : null
            ];
        }

        if ('tour' === $type) {
            return [
                'resource_type' => Trip::class,
                'resource_id' => $id ? (int) $id : null
            ];
        }

        if ('activity' === $type) {
            return [
                'resource_type' => TripActivity::class,
                'resource_id'   => $id ? (int) $id : null
            ];
        }

        if ('destination' === $type) {
            return [
                'resource_type' => TripDestination::class,
                'resource_id'   => $id ? (int) $id : null
            ];
        }

        if ('category' === $type) {
            return [
                'resource_type' => PostCategory::class,
                'resource_id'   => $id ? (int) $id : null
            ];
        }

        if ('post' === $type) {
            return [
                'resource_type' => Post::class,
                'resource_id'   => $id ? (int) $id : null
            ];
        }

        if ('page' === $type) {
            return [
                'resource_type' => BlogPage::class,
                'resource_id'   => $id ? (int) $id : null
            ];
        }

        if ('away' === $type) {
            return [
                'resource_type' => 'App\Models\AwayLink',
                'resource_id'   => $awayLink
            ];
        }
        
        if ("client" === $type) {
            return [
                'resource_type' => 'App\Models\Seo',
                'resource_id'   => $id ? (int) $id : null
            ];
        }
    }
}
