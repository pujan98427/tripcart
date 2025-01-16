<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreAgencyNavigationRequest;
use App\Http\Resources\Navigation\IndexResource;
use App\Http\Resources\Navigation\ListResource;
use App\Models\AgencyNavigation;
use App\Response\ApiResponse;
use App\Services\AgencyNavigationLinksService;
use Illuminate\Http\Request;
use Illuminate\support\Str;
use App\Services\Navigations\StoreService as NavigationStoreService;
use App\Services\Navigations\ShowService as NavigationShowService;
use App\Services\Navigations\FormatService as NavigationFormatService;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Support\Facades\DB;

class AgencyNavigationController extends Controller
{
    protected RedisService $redisService;

    public function __construct()
    {
        $this->redisService    = new RedisService();
    }

    public function index()
    {
        $navigations = AgencyNavigation::where('agency_id', userAgency('id'))
            ->get();

        return IndexResource::collection($navigations);
    }

    public function store(StoreAgencyNavigationRequest $request)
    {
        try {
            DB::beginTransaction();

            $navigations = AgencyNavigation::create([
                'agency_id' => userAgency('id'),
                'title' => $request->name,
                'slug' => Str::slug($request->name),
                'preview_items' => implode(', ', array_column($request->items, 'name')),
            ]);

            $navService = new NavigationStoreService($navigations->id, $request->items);
            $navService->store();

            DB::commit();

            return response()->json($navigations, 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return ApiResponse::error(message: 'Error while storing menu item.', statusCode: 400);
        }
    }

    public function show(string $slug)
    {
        $menu = AgencyNavigation::with([
            'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
        ])
            ->where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first(['title', 'id']);

        $showService = new NavigationShowService($menu->menus);

        $agency = userAgency();
        $slugs = $showService->flatten()->group()->slugify($agency->user_id)->generate();

        return response()->json([
            'name' => $menu->title,
            'items' => $slugs
        ], 200);
    }

    public function update(string $slug, StoreAgencyNavigationRequest $request)
    {
        try {
            DB::beginTransaction();

            $agency = userAgency();

            $navigation = AgencyNavigation::where('slug', $slug)
                ->where('agency_id', $agency->id)
                ->first();

            $navigation->title = $request->name;
            $navigation->preview_items = implode(', ', array_column($request->items, 'name'));
            $navigation->save();

            $navigation->menus()->delete();
            $navService = new NavigationStoreService($navigation->id, $request->items);
            $navService->store();

            DB::commit();

            $this->redisService->delete('navigation');
            $this->redisService->delete("navigation-$navigation->slug");
            return response()->json([], 204);
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error(message: $e->getMessage(), statusCode: 500);
        }
    }

    public function navigation()
    {
        $agency = userAgency();
        $seo = $agency->seo;

        $linkService = new AgencyNavigationLinksService();

        return response()->json([
            [
                'label' => 'Home',
                'link' => '/',
                'gid' => ':id/home'
            ],
            [
                'label' => 'Tour',
                'links' => $linkService->trips(data_get($seo, 'trip'))
            ], [
                'label' => 'Activity',
                'links' => $linkService->activities(data_get($seo, 'activity'))
            ],
            [
                'label' => 'Destination',
                'links' => $linkService->destinations(data_get($seo, 'destination'))
            ],
            [
                'label' => 'Blog',
                'links' => $linkService->posts(data_get($seo, 'post'))
            ],
            [
                'label' => 'Contact',
                'links' => $linkService->pages()
            ]
        ], 200);
    }

    public function destroy(string $slug)
    {
        $agency = userAgency();

        $nav = AgencyNavigation::where('slug', $slug)
            ->where('agency_id', $agency->id)
            ->first();

        if (!$nav) {
            return ApiResponse::error(message: 'Navigation menu not found', statusCode: 404);
        }
        $this->redisService->delete('navigation');
        $this->redisService->delete("navigation-$nav->slug");
        $nav->menus()->delete();
        $nav->delete();
        return response()->json([], 204);
    }

    public function getNavigationLists()
    {
        $navigations = AgencyNavigation::where('agency_id', userAgency('id'))
            ->get();

        return ListResource::collection($navigations);
    }

    public function getNavigationById(string $slug, Request $request)
    {
        if ($slug === 'default') {
            return $this->navigation();
        }
        $menu = AgencyNavigation::with([
            'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
        ])
            ->where('slug', $slug)
            ->where('agency_id', $request->agency_id?:userAgency('id'))
            ->first(['title', 'id']);
        if ($menu) {
            $showService = new NavigationFormatService($menu->menus);
            $agency = userAgency();
            $slugs = $showService->flatten()->group()->slugify($agency->user_id)->generate();
            return response()->json($slugs, 200);
        }else{
            return response()->json([], 200);
        }
    }
}
