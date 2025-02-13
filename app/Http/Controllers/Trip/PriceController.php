<?php

namespace App\Http\Controllers\Trip;

use App\Enums\GroupDiscountType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\PriceStoreRequest;
use App\Http\Resources\Trip\PriceResource;
use App\Http\Resources\Trip\TripMultiPackageResource;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripDatePrice;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Models\TripGroupDiscount;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\Tour\TripPackageService;

class PriceController extends Controller
{
    public function __construct(
        private readonly RedisService $redisService,
        private readonly TripPackageService $packageService,
    ) {}

    public function index(string $slug)
    {
        $trip = Trip::with(['prices' => fn($query) => $query->with('groupDiscounts')])->where('slug', $slug)->where('agency_id', userAgency('id'))->where('initial_factory', 0)->first('id');

        if (!$trip) {
            return ApiResponse::error(message: 'Tour not found');
        }

        return PriceResource::collection($trip->prices);
    }

    public function storeOld(string $slug, PriceStoreRequest $request): JsonResponse
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('homepage-post-list');
        $this->redisService->flushAll('homepage-destination-list');
        $this->redisService->flushAll('homepage-tour-list');

        $categoryArray = TripPriceCategory::where('agency_id', userAgency('id'))->get(['id', 'slug'])->mapWithKeys(function ($category) {
            return [$category->slug => $category->id];
        })
            ->all();

//        $categoryDefaultValue = TripPriceCategory::get(['id', 'slug', 'is_default'])->mapWithKeys(function ($category) {
//            return [$category->slug => $category->is_default];
//        })
//            ->all();

        $categoryDefaultValue = TripPriceCategory::query()
            ->where('agency_id', userAgency('id'))
            ->where('is_default', 1)
            ->first();


        try {
            DB::beginTransaction();
            $trip->prices()->each(function ($price) {
                $price->groupDiscounts()->delete();
                $price->delete();
            });

            foreach ($request->pricing as $key => $price) {
                if (!array_key_exists($price['for'], $categoryArray)) {
                    continue;
                }

                if (!empty($price['crossedPrice']) && ($price['crossedPrice'] <= $price['sellingPrice'])) {
                    return response()->json(['errors' => ["pricing.{$key}.sellingPrice" => ["Crossed price cannot be less than or equal to selling price for {$price['for']}"]]], 422);
                }
                $tripPrice = TripPrice::create([
                    'trip_id'                => $trip->id,
                    'trip_price_category_id' => $categoryArray[$price['for']],
                    'is_default'             => $categoryDefaultValue->slug === $price['for'],
                    'selling_price'          => $price['sellingPrice'],
                    'selling_type'           => $price['sellingType'],
                    'crossed_price'          => $price['crossedPrice'],
                    'min_pax'                => $price['minPax'],
                    'max_pax'                => $price['maxPax'],
                    'has_group_discount'     => $price['groupDiscountEnabled'],
                    'group_discount_type'    => $price['groupDiscountType']
                ]);


                // check if the trip has date and create one if it doesn't
                if ($trip->dates()->count() === 0) {
                    $trip->dates()->create([
                        'slug'           => Str::random(),
                        'starting_at'    => now(),
                        'total_pax'      => null,
                        'cutoff_time'    => 2,
                        'cutoff_type'    => 'day',
                        'repeat_enabled' => true,
                        'repeats'        => json_encode([
                            'in'   => 'daily',
                            'when' => []
                        ]),
                        'repeat_ends_at' => null
                    ]);
                }


                // Accessing the dates on which the trip has been scheduled
                $tripDateIds = TripDate::where('trip_id', $trip->id)->pluck('id')->toArray();

                if (count($tripDateIds) > 0) {
                    foreach ($tripDateIds as $tripDateId) {
                        // Plucking the price category ids for later comparison
                        $tripDatePriceCategoryIds = TripDatePrice::where('trip_date_id', $tripDateId)->pluck('trip_price_category_id')->toArray();

                        // Checking if the current category exists in the trip_date_prices table and if not create a new entry
                        if (!in_array($categoryArray[$price['for']], $tripDatePriceCategoryIds)) {
                            TripDatePrice::create([
                                'trip_date_id'           => $tripDateId,
                                'trip_price_category_id' => $categoryArray[$price['for']],
                                'selling_price'          => $price['sellingPrice'],
                                'selling_type'           => $price['sellingType'],
                                'crossed_price'          => $price['crossedPrice'],
                                'group_discount_type'    => $price['groupDiscountType'],
//                                'has_group_discount'     => $price['groupDiscountEnabled'],
                                'has_group_discount'     => false
                            ]);
                        }
                    }
                }

                if ($price['groupDiscountEnabled'] && count($price['discounts']) > 0 && $price['groupDiscountType'] === GroupDiscountType::GROUP_RANGE_DISCOUNT->value) {
                    foreach ($price['discounts'] as $discount) {
                        TripGroupDiscount::create([
                            'discountable_type' => TripPrice::class,
                            'discountable_id'   => $tripPrice->id,
                            'min_person'        => $discount['min'],
                            'max_person'        => $discount['max'],
                            'price'             => $discount['amount']
                        ]);
                    }
                }

                if ($price['groupDiscountEnabled'] && count($price['groupSizeDiscounts']) > 0 && $price['groupDiscountType'] === GroupDiscountType::GROUP_SIZE_DISCOUNT->value) {
                    foreach ($price['groupSizeDiscounts'] as $discount) {
                        TripGroupDiscount::create([
                            'group_name'        => $discount['group_name'],
                            'discountable_type' => TripPrice::class,
                            'discountable_id'   => $tripPrice->id,
                            'min_person'        => $discount['group_size'],
                            'max_person'        => $discount['group_size'],
                            'price'             => $discount['amount']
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
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Price update failed'.$e->getMessage());
            return ApiResponse::error([], 'An error occurred while saving the trip prices');
        }

        return ApiResponse::created('Tour price and discount created');
    }


    public function getPackages(string $slug): JsonResponse
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }
        $packages = TripMultiPackageResource::collection($trip->packages()->with(['tripPrices', 'tripPrices.TripPriceCategory'])->get());

        return ApiResponse::successObject($packages);
    }
    public function storePackages(string $slug, Request $request)
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }

        $success = $this->packageService->storePackages($trip, $request->all());

        if (!$success) {
            return ApiResponse::error([], 'Failed to save packages');
        }

        return ApiResponse::success([], 'Packages saved successfully');
    }

    public function fetchPackages(string $slug)
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }

        $packages = $trip->packages()->with(['priceCategories', 'details'])->get();

        return ApiResponse::success($packages);
    }

    public function store(string $slug, PriceStoreRequest $request): JsonResponse
    {
        // Fetch trip with early validation
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('homepage-post-list');
        $this->redisService->flushAll('homepage-destination-list');
        $this->redisService->flushAll('homepage-tour-list');
        // Prepare category mappings in a single query
        $categories = TripPriceCategory::where('agency_id', userAgency('id'))
            ->get(['id', 'slug', 'is_default']);

        $categoryArray = $categories->mapWithKeys(fn($category) => [$category->slug => $category->id])->all();
        $defaultCategory = $categories->firstWhere('is_default', 1);

        try {
            DB::beginTransaction();

            // Bulk delete existing prices and group discounts
            $existingPriceIds = $trip->prices()->pluck('id');
            TripGroupDiscount::whereIn('discountable_id', $existingPriceIds)
                ->where('discountable_type', TripPrice::class)
                ->delete();
            $trip->prices()->delete();

            $tripPrices = [];
            $tripDatePrices = [];
            $groupDiscounts = [];

            foreach ($request->pricing as $key => $price) {
                // Validate category and pricing
                if (!array_key_exists($price['for'], $categoryArray)) {
                    continue;
                }

                if (!empty($price['crossedPrice']) && ($price['crossedPrice'] <= $price['sellingPrice'])) {
                    return response()->json(['errors' => ["pricing.{$key}.sellingPrice" => ["Crossed price cannot be less than or equal to selling price for {$price['for']}"]]], 422);
                }

                // Prepare trip price data
                $tripPrice = [
                    'trip_id'                => $trip->id,
                    'trip_price_category_id' => $categoryArray[$price['for']],
                    'is_default'             => $defaultCategory->slug === $price['for'],
                    'selling_price'          => $price['sellingPrice'],
                    'selling_type'           => $price['sellingType'],
                    'crossed_price'          => $price['crossedPrice'],
                    'min_pax'                => $price['minPax'],
                    'max_pax'                => $price['maxPax'],
                    'has_group_discount'     => $price['groupDiscountEnabled'],
                    'group_discount_type'    => $price['groupDiscountType']
                ];
                $tripPrices[] = $tripPrice;

                // Ensure trip has at least one date
                $this->ensureTripHasDate($trip);

                // Prepare trip date prices
                $this->prepareTripDatePrices(
                    $trip,
                    $categoryArray,
                    $price,
                    $tripDatePrices
                );

                // Prepare group discounts
                $this->prepareGroupDiscounts(
                    $categoryArray,
                    $price,
                    $groupDiscounts
                );
            }

            // Bulk insert trip prices
            if (!empty($tripPrices)) {
                TripPrice::insert($tripPrices);
                $insertedPriceIds = TripPrice::where('trip_id', $trip->id)
                    ->select('id', 'trip_price_category_id')
                    ->whereIn('trip_price_category_id', array_values($categoryArray))
                    ->get();

                // Bulk insert trip date prices
                if (!empty($tripDatePrices)) {
                    TripDatePrice::insert($tripDatePrices);
                }

                // Bulk insert group discounts
                $groupDiscountsToInsert = collect($groupDiscounts)->map(function($categoryWiseDiscounts, $trip_price_category_id) use ($insertedPriceIds) {
                    return collect($categoryWiseDiscounts)->map(function($discount) use ($insertedPriceIds, $trip_price_category_id) {
                        $price = $insertedPriceIds->firstWhere(
                            'trip_price_category_id',
                            $trip_price_category_id
                        );
                        return array_merge($discount, [
                            'discountable_id' => $price->id,
                            'discountable_type' => TripPrice::class
                        ]);
                    })->toArray();
                })->toArray();
//                flatten the array in one level
                $groupDiscountsToInsert = array_merge(...array_values($groupDiscountsToInsert));
                if (!empty($groupDiscountsToInsert)) {
                    TripGroupDiscount::insert($groupDiscountsToInsert);
                }
            }

            // Update trip publication and deposit details
            $trip->update([
                'is_published' => booleanValToNum($request->is_published),
                'deposit_type' => $request->deposit_type,
                'deposit_value' => $request->deposit_value
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], 'An error occurred while saving the trip prices');
        }

        return ApiResponse::created('Tour price and discount created');
    }

// Extract trip date creation logic
    private function ensureTripHasDate(Trip $trip): void
    {
        if ($trip->dates()->count() === 0) {
            $trip->dates()->create([
                'slug' => Str::random(),
                'starting_at' => now(),
                'total_pax' => null,
                'cutoff_time' => 2,
                'cutoff_type' => 'day',
                'repeat_enabled' => true,
                'repeats' => json_encode([
                    'in' => 'daily',
                    'when' => []
                ]),
                'repeat_ends_at' => null
            ]);
        }
    }

// Extract trip date price preparation logic
    private function prepareTripDatePrices(
        Trip $trip,
        array $categoryArray,
        array $price,
        array &$tripDatePrices
    ): void {
        $tripDateIds = TripDate::where('trip_id', $trip->id)->pluck('id')->toArray();

        if (count($tripDateIds) > 0) {
            foreach ($tripDateIds as $tripDateId) {
                $tripDatePriceCategoryIds = TripDatePrice::where('trip_date_id', $tripDateId)
                    ->pluck('trip_price_category_id')
                    ->toArray();

                if (!in_array($categoryArray[$price['for']], $tripDatePriceCategoryIds)) {
                    $tripDatePrices[] = [
                        'trip_date_id' => $tripDateId,
                        'trip_price_category_id' => $categoryArray[$price['for']],
                        'selling_price' => $price['sellingPrice'],
                        'selling_type' => $price['sellingType'],
                        'crossed_price' => $price['crossedPrice'],
                        'group_discount_type' => $price['groupDiscountType'],
                        'has_group_discount' => false
                    ];
                }
            }
        }
    }

// Extract group discount preparation logic
    private function prepareGroupDiscounts(
        array $categoryArray,
        array $price,
        array &$groupDiscounts
    ): void {
        if ($price['groupDiscountEnabled']) {
            $categoryId = $categoryArray[$price['for']];
            if (count($price['discounts']) > 0 &&
                $price['groupDiscountType'] === GroupDiscountType::GROUP_RANGE_DISCOUNT->value) {
                foreach ($price['discounts'] as $discount) {
                    $groupDiscounts[$categoryId][] = [
                        'min_person' => $discount['min'],
                        'max_person' => $discount['max'],
                        'price' => $discount['amount']
                    ];
                }
            }

            if (count($price['groupSizeDiscounts']) > 0 &&
                $price['groupDiscountType'] === GroupDiscountType::GROUP_SIZE_DISCOUNT->value) {
                foreach ($price['groupSizeDiscounts'] as $discount) {
                    $groupDiscounts[$categoryId][] = [
                        'group_name' => $discount['group_name'],
                        'min_person' => $discount['group_size'],
                        'max_person' => $discount['group_size'],
                        'price' => $discount['amount']
                    ];
                }
            }
        }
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
