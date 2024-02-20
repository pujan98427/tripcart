<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Navigation\IndexResource;
use App\Models\AgencyNavigation;
use Illuminate\Http\Request;

class AgencyNavigationController extends Controller
{
    public function index()
    {
        $navigations = AgencyNavigation::where('agency_id', auth()->user()->agency->id)
            ->get();

        return IndexResource::collection($navigations);
    }

    public function particular(string $slug, string $id)
    {
        $navigation = AgencyNavigation::where('agency_id', auth()->user()->agency->id)
            ->where('slug', $slug)
            ->first();
    }
}
