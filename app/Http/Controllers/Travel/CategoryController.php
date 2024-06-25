<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\Travel\CategoryResource;
use App\Models\TravelCategory;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $categories = TravelCategory::select(['title', 'slug'])->where('disabled', 0)->get();
        return CategoryResource::collection($categories);
        // dd(TravelCategory::select(['title', 'slug'])->where('disabled', 0)->get());
        // return Cache::remember('travel_category', 1 * 24 * 60 * 60, function () {
        //     return CategoryResource::collection(TravelCategory::select(['title', 'slug'])->where('disabled', 0)->get());
        // });
    }
}
