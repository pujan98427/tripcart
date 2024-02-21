<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Navigation\IndexResource;
use App\Models\AgencyNavigation;
use App\Services\AgencyNavigationLinksService;
use Illuminate\Http\Request;

class AgencyNavigationController extends Controller
{
    public function index()
    {
        $navigations = AgencyNavigation::where('agency_id', auth()->user()->agency->id)
            ->get();

        return IndexResource::collection($navigations);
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
