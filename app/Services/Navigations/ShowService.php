<?php

namespace App\Services\Navigations;

use App\Models\Agency;
use App\Models\AgencyNavigationMenu;
use App\Models\BlogPage;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Seo;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Services\AgencyNavigationLinksService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class ShowService
{
    public ?SupportCollection $flattened = null;

    public ?SupportCollection $grouped = null;

    public array $slugged = [];


    public function __construct(
        public Collection $menus
    ) {
        $this->flattened = collect();
        $this->grouped = collect();
    }

    /**
     * Flatten the nested menu
     *
     * @return ShowService
     */
    public function flatten(): ShowService
    {
        $this->menus->each(function ($menu) {
            $menu->submenus->each(function ($secondLevel) {
                $secondLevel->submenus->each(function ($lastLevel) {
                    $this->flattened->push($lastLevel->only(['resource_type', 'resource_id', 'is_collection', 'general_id']));
                });
                $this->flattened->push($secondLevel->only(['resource_type', 'resource_id', 'is_collection', 'general_id']));
            });
            $this->flattened->push($menu->only(['resource_type', 'resource_id', 'is_collection', 'general_id']));
        });

        return $this;
    }

    /**
     * Group flattened menu according to resource type
     *
     * @return ShowService
     */
    public function group(): ShowService
    {
        $this->grouped = $this->flattened->groupBy('resource_type');

        return $this;
    }

    /**
     * Generate the slug from resource while implementing hash table
     *
     * @return ShowService
     */
    public function slugify(int $userId): ShowService
    {

        $seo = Seo::where('agency_id', auth()->check() ? userAgency('id') : agency('id'))
            ->first();

        foreach ($this->grouped as $type => $group) {
            if ($type === Agency::class) {
                $this->slugged[md5(Agency::class . '-' . $group[0]['resource_id'])] =  '/';
            }

            if ($type === Trip::class) {
                $ids = $group->pluck('resource_id');

                $trips = Trip::whereIn('id', $ids)
                    ->get(['id', 'slug'])
                    ->mapWithKeys(function ($d) {
                        return [
                            $d->id => $d->slug
                        ];
                    });

                $seoTripSlug = $seo ? $seo->trip : 'tour';

                foreach ($ids as $id) {
                    if ($id) {
                        $this->slugged[md5(Trip::class . '-' . $id)] = '/' . $seoTripSlug . '/' . $this->linkResolver($trips, $id);
                    } else {
                        $this->slugged[md5(Trip::class . '-' . $id)] = '/' . $seoTripSlug;
                    }
                }
            }

            if ($type === TripDestination::class) {
                $ids = $group->pluck('resource_id');

                $destinations = TripDestination::whereIn('id', $ids)
                    ->get(['id', 'slug'])
                    ->mapWithKeys(function ($d) {
                        return [
                            $d->id => $d->slug
                        ];
                    });

                $seoDestinationSlug = $seo ? $seo->destination : 'destination';

                foreach ($ids as $id) {
                    if ($id) {
                        $this->slugged[md5(TripDestination::class . '-' . $id)] = '/' . $seoDestinationSlug . '/' . $this->linkResolver($destinations, $id);
                    } else {
                        $this->slugged[md5(TripDestination::class . '-' . $id)] = '/' . $seoDestinationSlug;
                    }
                }
            }

            if ($type === TripActivity::class) {
                $ids = $group->pluck('resource_id');

                $activities = TripActivity::whereIn('id', $ids)
                    ->get(['id', 'slug'])
                    ->mapWithKeys(function ($d) {
                        return [
                            $d->id => $d->slug
                        ];
                    });

                $seoActivitySlug = $seo ? $seo->activity : 'activity';

                foreach ($ids as $id) {
                    if ($id) {
                        $this->slugged[md5(TripActivity::class . '-' . $id)] = '/' . $seoActivitySlug . '/' . $this->linkResolver($activities, $id);
                    } else {
                        $this->slugged[md5(TripActivity::class . '-' . $id)] = '/' . $seoActivitySlug;
                    }
                }
            }

            if ($type === PostCategory::class) {
                $ids = $group->pluck('resource_id');

                $postCategories = PostCategory::whereIn('id', $ids)
                    ->get(['id', 'slug'])
                    ->mapWithKeys(function ($d) {
                        return [
                            $d->id => $d->slug
                        ];
                    });

                $seoPostCategorySlug = $seo? $seo->post_category : 'category';

                foreach ($ids as $id) {
                    if ($id) {
                        $this->slugged[md5(PostCategory::class . '-' . $id)] = '/' . $seoPostCategorySlug . '/' . $this->linkResolver($postCategories, $id);
                    } else {
                        $this->slugged[md5(PostCategory::class . '-' . $id)] = '/' . $seoPostCategorySlug;
                    }
                }
            }

            if ($type === Post::class) {
                $ids = $group->pluck('resource_id');
                $posts = Post::whereIn('id', $ids)
                    ->get(['id', 'slug'])
                    ->mapWithKeys(function ($d) {
                        return [
                            $d->id => $d->slug
                        ];
                    });
                $seoPostSlug = $seo? $seo->post: 'blog';

                foreach ($ids as $id) {
                    if ($id) {
                        $this->slugged[md5(Post::class . '-' . $id)] = '/' . $this->linkResolver($posts, $id);
                    } else {
                        $this->slugged[md5(Post::class . '-' . $id)] = '/' . $seoPostSlug;
                    }
                }
            }

            if ($type === BlogPage::class) {
                $ids = $group->pluck('resource_id');
                $pages = BlogPage::whereIn('id', $ids)
                    ->get(['id', 'slug'])
                    ->mapWithKeys(function ($d) {
                        return [
                            $d->id => $d->slug
                        ];
                    });

                foreach ($ids as $id) {
                    $blogpage = BlogPage::whereId($id)->first();
                    $blog_page_parent = null;
                    if ($blogpage) {
                        $blog_page_parent = $blogpage->parent_id;
                    }
                    $parent_slug = null;
                    if (($blog_page_parent != null)) {
                        $parent_slug = BlogPage::whereId($blog_page_parent)->first()->slug;
                    }
                    if ($id) {
                            $this->slugged[md5(BlogPage::class . '-' . $id)] = '/'.($parent_slug?$parent_slug.'/':'' ). $this->linkResolver($pages, $id);
                        } else {
                            $this->slugged[md5(BlogPage::class . '-' . $id)] = '#';
                        }
                    }
            }

            if ($type === Seo::class) {
                foreach($group as $seoGroup){
                    $seo = Seo::select('trip','activity','destination','post_category','post','blog_page','client_account')->find($seoGroup['resource_id']);
                    if($seo){
                        if (strpos($seoGroup['general_id'], 'client') !== false) {
                            $this->slugged[md5(Seo::class . '-' . $seoGroup['resource_id'])] = "/$seo->client_account";
                        }
                    }
                }
            }

            if ($type === 'App\Models\AwayLink') {
                foreach ($group as $g) {
                    $this->slugged[md5('App\Models\AwayLink' . '-' . $g['resource_id'])] = $g['resource_id'];
                }
            }
        }

        return $this;
    }

    /**
     * Generate the menu using original data
     *
     * @return array
     */
    public function generate(): array
    {
        $navigations = [];
        $this->menus->each(function ($menu) use (&$navigations) {

            $navigations[] = [
                'name' => $menu->name,
                'gid' => $menu->general_id,
                'custom_link' => $menu->custom_link,
                'link' => $menu->initial_slug ? $this->nullToSlugChanger($this->slugged[md5($menu->resource_type . '-' . $menu->resource_id)], $menu->initial_slug): null,
                'links' => $menu->submenus->map(function ($secondMenu) {
                    return [
                        'name' => $secondMenu->name,
                        'gid' => $secondMenu->general_id,
                        'custom_link' => $secondMenu->custom_link,
                        'link' => $secondMenu->initial_slug ? $this->nullToSlugChanger($this->slugged[md5($secondMenu->resource_type . '-' . $secondMenu->resource_id)], $secondMenu->initial_slug): null,
                        'links' => $secondMenu->submenus->map(function ($lastMenu) {
                            return [
                                'name' => $lastMenu->name,
                                'custom_link' => $lastMenu->custom_link,
                                'gid' => $lastMenu->general_id,
                                'link' => $lastMenu->initial_slug ? $this->nullToSlugChanger($this->slugged[md5($lastMenu->resource_type . '-' . $lastMenu->resource_id)], $lastMenu->initial_slug): null,
                                'links' => []
                            ];
                        })
                    ];
                }),
            ];
        });
        return $navigations;
    }

    /**
     * Generate the menu used on agency sites.
     *
     * @param AgencyNavigationLinksService $linkService
     * @param string $homePath
     * @return void
     */
    public function menuForFrontend(AgencyNavigationLinksService $linkService, string $homePath)
    {
        $navigations = [];

        $this->menus->each(function ($menu) use (&$navigations, $linkService, $homePath) {
            $navigations[] = [
                'name' => $menu->name,
                'gid' => $menu->general_id,
                'custom_link' => $menu->custom_link,
                'link' => $menu->initial_slug?$this->linkProvider($menu, $linkService, $homePath):null,
                'links' => $menu->submenus->map(function ($secondMenu) use ($linkService, $homePath) {
                    return [
                        'name' => $secondMenu->name,
                        'gid' => $secondMenu->general_id,
                        'link' => $secondMenu->initial_slug?$this->linkProvider($secondMenu, $linkService, $homePath):null,
                        'custom_link' => $secondMenu->custom_link,
                        'links' => $secondMenu->submenus->map(function ($lastMenu) use ($linkService, $homePath) {
                            return [
                                'name' => $lastMenu->name,
                                'gid' => $lastMenu->general_id,
                                'custom_link' => $lastMenu->custom_link,
                                'link' => $lastMenu->initial_slug?$this->linkProvider($lastMenu, $linkService, $homePath):null,
                                'links' => []
                            ];
                        })
                    ];
                }),
            ];
        });

        return $navigations;
    }

    /**
     * Get the grouped data
     *
     * @return void
     */
    public function get()
    {
        return $this->grouped;
    }

    /**
     * It checks whether the link is an away link or an app-specific link.
     *
     * @param AgencyNavigationMenu $menu
     * @param AgencyNavigationLinksService $linkService
     * @param string $homePath
     * @return string
     */
    private function linkProvider(AgencyNavigationMenu $menu, AgencyNavigationLinksService $linkService, string $homePath): string
    {
        if ($menu->resource_type === 'App\Models\AwayLink') {
            return $menu->resource_id;
        }

        return $linkService->urlPath($homePath . $this->nullToSlugChanger($this->slugged[md5($menu->resource_type . '-' . $menu->resource_id)], $menu->initial_slug));
    }

    /**
     * If the URI is not in a slugged array, then provide a null string.
     *
     * @param Collection|SupportCollection $collect
     * @param string|integer $id
     * @return string
     */
    private function linkResolver(Collection|SupportCollection $collect, string|int $id): string
    {
        if ($collect->contains($id)) {
            return $collect[$id];
        }

        return 'null';
    }

    /**
     * Change the null from the slugged array to the initial slug.
     *
     * @param string $path
     * @param string $uriToFeed
     * @return string
     */
    private function nullToSlugChanger(string $path, string $uriToFeed): string
    {
        if (str_contains($path, 'null')) {
            $splittedURI = explode('/', $uriToFeed);

            if (count($splittedURI) === 4) {
                return str_replace('null', $splittedURI[count($splittedURI)-2].'/'.$splittedURI[count($splittedURI) - 1], $path);
            }
            return str_replace('null', $splittedURI[count($splittedURI) - 1], $path);
        }

        return $path;
    }
}
