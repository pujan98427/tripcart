<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreAgencyNavigationRequest;
use App\Http\Resources\Navigation\IndexResource;
use App\Models\AgencyNavigation;
use App\Response\ApiResponse;
use App\Services\AgencyNavigationLinksService;
use Illuminate\Http\Request;
use Illuminate\support\Str;

class AgencyNavigationController extends Controller
{
    public function index()
    {
        $navigations = AgencyNavigation::where('agency_id', auth()->user()->agency->id)
            ->get();

        return IndexResource::collection($navigations);
    }

    public function store(StoreAgencyNavigationRequest $request)
    {
        try {
            AgencyNavigation::create([
                'agency_id' => auth()->user()->agency->id,
                'title' => $request->name,
                'slug' => Str::slug($request->name),
                'preview_items' => implode(', ', array_column($request->items, 'name')),
                'menu_items' => $request->items
            ]);
        } catch (\Exception $e) {
            return ApiResponse::error(message: 'Error while storing menu item.', statusCode: 400);
        }

        return response()->json([], 201);
    }

    public function navigation()
    {
        $seo = auth()->user()->seo;

        $linkService = new AgencyNavigationLinksService(auth()->user()->agency->domain);

        return response()->json([
            [
                'label' => 'Home',
                'link' => '/'
            ],
            [
                'label' => 'Trip',
                'links' => $linkService->trips($seo->trip, auth()->id())
            ], [
                'label' => 'Activity',
                'links' => $linkService->activities($seo->activity, auth()->id())
            ],
            [
                'label' => 'Destination',
                'links' => $linkService->destinations($seo->destination, auth()->id())
            ]
        ], 200);
    }

    public function particular(string $slug, string $id)
    {
        $navigation = AgencyNavigation::where('agency_id', auth()->user()->agency->id)
            ->where('slug', $slug)
            ->first();
    }
}
