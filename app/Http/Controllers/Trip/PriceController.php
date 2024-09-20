<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\PriceStoreRequest;
use App\Http\Resources\Trip\PriceResurce;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripDatePrice;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Models\TripGroupDiscount;
use App\Services\TripDate\TripCacheService;

class PriceController extends Controller
{
    public function __construct(
        private readonly TripCacheService $tripCacheService,
    ) {}
    public function index(string $slug)
    {
        $trip = Trip::with(['prices' => fn($query) => $query->with('groupDiscounts')])->where('slug', $slug)->where('agency_id', userAgency('id'))->where('initial_factory', 0)->first('id');

        if (!$trip) {
            return ApiResponse::error(message: 'Tour not found');
        }

        return PriceResurce::collection($trip->prices);
    }

    public function store(string $slug, PriceStoreRequest $request): JsonResponse
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }

        $categoryArray = TripPriceCategory::where('agency_id', userAgency('id'))->get(['id', 'slug'])->mapWithKeys(function ($category) {
            return [$category->slug => $category->id];
        })
            ->all();

        $categoryDefaultValue = TripPriceCategory::get(['id', 'slug', 'is_default'])->mapWithKeys(function ($category) {
            return [$category->slug => $category->is_default];
        })
            ->all();

        $trip->prices()->each(function ($price) {
            $price->groupDiscounts()->delete();
            $price->delete();
        });

        foreach ($request->pricing as $key => $price) {
            if (!array_key_exists($price['for'], $categoryArray)) {
                continue;
            }

            if ($price['crossedPrice'] && $price['crossedPrice'] <= $price['sellingPrice']) {
                return response()->json(['errors' => ["pricing.{$key}.sellingPrice" => ["Crossed price cannot be less than or equal to selling price for {$price['for']}"]]], 422);
            }

            $tripPrice = TripPrice::create([
                'trip_id' => $trip->id,
                'trip_price_category_id' => $categoryArray[$price['for']],
                'is_default' => $categoryDefaultValue[$price['for']],
                'selling_price' => $price['sellingPrice'],
                'selling_type' => $price['sellingType'],
                'crossed_price' => $price['crossedPrice'],
                'min_pax' => $price['minPax'],
                'max_pax' => $price['maxPax'],
                'has_group_discount' => $price['groupDiscountEnabled']
            ]);

            // Accessing the dates on which the trip has been scheduled
            $tripDateIds = TripDate::where('trip_id', $trip->id)->pluck('id')->toArray();

            if (count($tripDateIds) > 0) {
                foreach ($tripDateIds as $tripDateId) {
                    // Plucking the price category ids for later comparision
                    $tripDatepriceCategoryIds = TripDatePrice::where('trip_date_id', $tripDateId)->pluck('trip_price_category_id')->toArray();

                    // Checking if the current category exists in the tripdateprice table and if not create a new entry
                    if (!in_array($categoryArray[$price['for']], $tripDatepriceCategoryIds)) {
                        $tripDatePrice = TripDatePrice::create([
                            'trip_date_id' => $tripDateId,
                            'trip_price_category_id' => $categoryArray[$price['for']],
                            'selling_price' => $price['sellingPrice'],
                            'selling_type' => $price['sellingType'],
                            'crossed_price' => $price['crossedPrice'],
                            'has_group_discount' => $price['groupDiscountEnabled']
                        ]);
                    }
                }
            }

            if ($price['groupDiscountEnabled'] && count($price['discounts']) > 0) {
                foreach ($price['discounts'] as $discount) {
                    TripGroupDiscount::create([
                        'discountable_type' => TripPrice::class,
                        'discountable_id' => $tripPrice->id,
                        'min_person' => $discount['min'],
                        'max_person' => $discount['max'],
                        'price' => $discount['amount']
                    ]);
                }
            }
        }

        $trip->update(['is_published' => booleanValToNum($request->is_published)]);

        /**
         * Store Deposit type and value
         */
        $trip->deposit_type = $request->deposit_type;
        $trip->deposit_value = $request->deposit_value;
        $trip->save();
        $this->tripCacheService->setTripDatesCache($trip->id);
        return ApiResponse::created('Tour price and discount created');
    }

    public function getTripDepositAmount(string $slug)
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }
        $agency = userAgency();

        $depositType = $trip->deposit_type;
        $depositValue = $trip->deposit_value;

        $globalDepositType = $agency->deposit_type;
        $globalDepositValue = $agency->deposit_value;

        // If the trip deposit value is empty, then use the agency deposit value
        if (blank($depositValue)) {
            $depositType = $agency->deposit_type;
        }

        return ApiResponse::success([
            'deposit_type' => $depositType,
            'deposit_value' => $depositValue,
            'global_deposit_type' => $globalDepositType,
            'global_deposit_value' => $globalDepositValue
        ]);
    }
}
