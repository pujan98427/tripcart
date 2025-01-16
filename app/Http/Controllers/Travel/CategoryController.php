<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\Travel\CategoryResource;
use App\Models\TravelCategory;

class CategoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return CategoryResource::collection(TravelCategory::select(['title', 'slug'])->where('disabled', 0)->get());
    }
}
