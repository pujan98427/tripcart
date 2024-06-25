<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use App\Http\Resources\Travel\PriceCategoryResource;
use App\Http\Resources\Travel\SwiftPriceCategoryResource;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Response\ApiResponse;
use Egulias\EmailValidator\Result\Reason\UnableToGetDNSRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PriceCategoryController extends Controller
{
    public function index()
    {
        return Cache::remember('travel_price_category' . auth()->user()->slug, 1 * 24 * 60 * 60, function () {
            return PriceCategoryResource::collection(TripPriceCategory::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->get());
        });
    }

    public function pricing()
    {
        $category = TripPriceCategory::where('user_id', auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
            ->where('status', 1)
            ->orderBy('is_default', 'DESC')
            ->get(['label', 'localized', 'slug']);

        return SwiftPriceCategoryResource::collection($category);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:25']
        ]);

        TripPriceCategory::create([
            'user_id' => auth()->id(),
            'agency_id' => auth()->user()->agency_id,
            'label' => $request->name,
            'localized' => $request->name,
            'slug' => Str::slugify(TripPriceCategory::class, $request->name),
            'is_default' => 0,
            'is_system_populated' => 0,
            'status' => 1
        ]);

        Cache::forget('travel_price_category' . auth()->user()->slug);

        return ApiResponse::created('Created successfully');
    }

    public function update(Request $request, string $slug): JsonResponse
    {
        $category = TripPriceCategory::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->where('slug', $slug)->first();

        if (!$category) {
            return ApiResponse::error(message: 'Price category not found');
        }

        $message = '';

        if ($request->query('change') === 'field') {
            $request->validate([
                'name' => ['required', 'string', 'min:2', 'max:25']
            ]);

            $category->label = $request->name;
            $category->localization = $request->name;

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

            $previousActive = TripPriceCategory::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->where('is_default', 1)->first();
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

        Cache::forget('travel_price_category' . auth()->user()->slug);

        return ApiResponse::created($message);
    }

    public function destroy(string $slug)
    {
        $category = TripPriceCategory::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->where('slug', $slug)->first();

        if (!$category) {
            return ApiResponse::error(message: 'Price category not found');
        }

        $category->delete();

        Cache::forget('travel_price_category' . auth()->user()->slug);

        return ApiResponse::noContent();
    }
}
