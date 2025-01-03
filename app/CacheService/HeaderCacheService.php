<?php

namespace App\CacheService;

use App\Models\AgencyNavigation;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;
use App\Services\Navigations\ShowService as NavigationShowService;

class HeaderCacheService
{
    use ValidatesClassName;
    protected RedisService $redisService;

    public function __construct()
    {
        $this->redisService    = new RedisService();
    }

    public function setCache($agency = null, $menu_id = null): void
    {
        $navigations = $agency->navigationMenuProvider();
        $menu = AgencyNavigation::with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
            ->where('slug', $menu_id)
            ->where('agency_id', $agency->id)
            ->first(['title', 'id']);
        
        if ($menu) {
            $showService = new NavigationShowService($menu->menus);
            $slugs = $showService->flatten()->group()->slugify($agency->user_id)->generate();
            $navigations = $slugs;
        }else{
            $navigations = $navigations;
        }
        $this->redisService->set('navigation', $navigations);
    }

    public function setIndividualCache($agency = null, $menu_id = null): void
    {
        $menu = AgencyNavigation::with([
            'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
        ])
            ->where('slug', $menu_id)
            ->where('agency_id', $agency->id)
            ->first(['title', 'id']);
        if ($menu) {
            $showService = new NavigationShowService($menu->menus);
            $slugs = $showService->flatten()->group()->slugify($agency->user_id)->generate();
            $navigations = $slugs;
        }elseif ($menu_id=='default'){
            $navigations = $agency->navigationMenuProvider();
        }else{
            $navigations = [];
        }
        $this->redisService->set("navigation-$menu_id", $navigations);
    }

    public function resetCache(): void
    {
        $this->redisService->delete('navigation');
    }
}
