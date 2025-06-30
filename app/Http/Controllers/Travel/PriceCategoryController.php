<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use App\Http\Resources\Travel\PriceCategoryResource;
use App\Http\Resources\Travel\SwiftPriceCategoryResource;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PriceCategoryController extends Controller
{
    public function index()
    {
        $agency = userAgency();
        return PriceCategoryResource::collection(TripPriceCategory::where('agency_id', $agency->id)->get());
    }

    public function pricing()
    {
        $category = TripPriceCategory::query()
            ->where('agency_id', userAgency('id'))
            ->where('status', 1)
            ->orderBy('created_at')
            ->get(['label', 'localized', 'slug']);

        return SwiftPriceCategoryResource::collection($category);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:25']
        ]);

        $agency = userAgency();

        TripPriceCategory::updateOrCreate(['agency_id' => $agency->id, 'slug' => Str::slugify(TripPriceCategory::class, $request->name)],[
            'user_id' => auth()->id(),
            'label' => $request->name,
            'age_group' => $request->age_group,
            'description' => $request->description,
            'localized' => $request->name,
            'is_default' => 0,
            'is_system_populated' => 0,
            'status' => 1
        ]);

        return ApiResponse::created('Created successfully');
    }

    public function update(Request $request, string $slug): JsonResponse
    {
        $agency = userAgency();
        $category = TripPriceCategory::where('agency_id', $agency->id)->where('slug', $slug)->first();

        if (!$category) {
            return ApiResponse::error(message: 'Price category not found');
        }

        $message = '';

        if ($request->query('change') === 'field') {
            $request->validate([
                'name' => ['required', 'string', 'min:2', 'max:25']
            ]);
            $category->label = $request->name;
            $category->localized = $request->name;
            $category->age_group = $request->age_group;
            $category->description = $request->description;
            $message = 'Updated successfully';
        }

        if ($request->query('change') === 'status') {
            if ($category->is_default) {
                return ApiResponse::error(message: 'Cannot change the status of default category', statusCode: 400);
            }

            $category->status = !$category->status;
            $message = 'Price category status changed';
        }

        if ($request->query('change') === 'default') {
            if (!$category->status) {
                return ApiResponse::error(message: 'Cannot change set the disabled category to default', statusCode: 400);
            }

            $previousActive = TripPriceCategory::where('agency_id', $agency->id)->where('is_default', 1)->first();
            TripPrice::where('trip_price_category_id', $previousActive->id)->where('is_default', 1)->update(['is_default' => 0]);
            if ($previousActive && $previousActive->slug !== $category->slug) {
                $previousActive->is_default = 0;
                $previousActive->save();
            }

            $category->is_default = 1;
            TripPrice::where('trip_price_category_id', $category->id)->where('is_default', 0)->update(['is_default' => 1]);
            $message = 'Price category is set as default';
        }

        $category->save();
        return ApiResponse::created($message);
    }

    public function destroy(string $slug)
    {
        $agency = userAgency();
        $category = TripPriceCategory::where('agency_id', $agency->id)->where('slug', $slug)->first();

//        does not allow to delete default category
        if ($category->is_default) {
            return ApiResponse::error(message: 'Cannot delete default category', statusCode: 400);
        }
        if (!$category) {
            return ApiResponse::error(message: 'Price category not found');
        }

        try {
            $category->delete();
        }catch (\Exception $exception){
            return ApiResponse::error(message: "Can't delete this category. It is currently set as the primary price category for one or more tours in your listing.", statusCode: 400);
        }
        return ApiResponse::noContent();
    }

    public function batchUpdate(Request $request)
    {
        $agency = userAgency();
        $categories = $request->input('categories', []);

        if (!is_array($categories) || empty($categories)) {
            return ApiResponse::error(message: 'No categories provided', statusCode: 422);
        }


        foreach ($categories as $cat) {
            if (!isset($cat['slug'])) {
                continue;
            }
            $category = TripPriceCategory::where('agency_id', $agency->id)->where('slug', $cat['slug'])->first();
            if (!$category) {
                continue;
            }
            // Validate fields as needed
            $category->label = $cat['name'] ?? $category->label;
            $category->localized = $cat['name'] ?? $category->localized;
            $category->age_group = $cat['age_group'] ?? $category->age_group;
            $category->description = $cat['description'] ?? $category->description;
            $category->accommodation = $cat['accommodation'] ?? $category->accommodation;
            $category->save();
        }
        return ApiResponse::success([], 'Batch update completed', 200);
    }
}
