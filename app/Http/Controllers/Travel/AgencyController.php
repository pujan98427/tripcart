<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Travel\AgencyStoreRequest;
use App\Models\Agency;
use App\Models\TravelCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class AgencyController extends Controller
{
    public function store(AgencyStoreRequest $request): JsonResponse
    {
        $category = TravelCategory::where('slug', $request->category)->first();

        if (!$category) {
            return ApiResponse::error([], 'Category not found');
        }

        Agency::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'travel_category_id' => $category->id
        ]);

        return ApiResponse::noContent();
    }
}
