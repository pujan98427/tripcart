<?php

namespace App\Http\Controllers\Trip;

use App\CacheService\TripCacheService;
use App\Enums\GroupDiscountType;
use App\Enums\TripPackageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\MultiPackagePriceStoreRequest;
use App\Http\Requests\Trip\PriceStoreRequest;
use App\Http\Resources\Trip\PriceResource;
use App\Http\Resources\Trip\TripMultiPackageResource;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripDatePrice;
use App\Models\TripGroupDiscount;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Response\ApiResponse;
use App\Services\Redis\Agency\RedisService;
use App\Services\Tour\TripPackageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
    public function getTripPriceOtherInfo(string $slug): JsonResponse
    {
        $trip = Trip::with('primaryTripPriceCategory')
            ->where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }
        $data = [
            'type' => $trip->packages->count() ? TripPackageType::MULTIPLE->value : TripPackageType::SINGLE->value,
            'primary_trip_price_category_slug' => $trip->primaryTripPriceCategory?->slug ??
                TripPriceCategory::query()->where('agency_id', userAgency('id'))->where('is_default', 1)->first()?->slug,
        ];

        return ApiResponse::successObject($data);
    }
    public function storePackages(string $slug, MultiPackagePriceStoreRequest $request)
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

    public function store(string $slug, PriceStoreRequest $request): JsonResponse
    {
        // Fetch trip with early validation
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }

        try {
            DB::beginTransaction();

            $this->redisService->flushAll('homepage-activities-list');
            $this->redisService->flushAll('homepage-post-list');
            $this->redisService->flushAll('homepage-destination-list');
            $this->redisService->flushAll('homepage-tour-list');
            // Prepare category mappings in a single query
            $categories = TripPriceCategory::where('agency_id', userAgency('id'))
                ->get(['id', 'slug', 'is_default', 'status']);
            $tripPriceCategory = TripPriceCategory::where('agency_id', userAgency('id'))
                ->where('slug', $request->primary_price_category_slug)
                ->first();
            $categoryArray = $categories->mapWithKeys(fn($category) => [$category->slug => $category->id])->all();

            // Get current categories from request to identify removed ones
            $requestCategorySlugs = collect($request->pricing)->pluck('for')->toArray();
            $requestCategoryIds = array_intersect_key($categoryArray, array_flip($requestCategorySlugs));

            // Delete prices and related data for removed categories before bulk delete
            $this->deleteRemovedCategoryPrices($trip, array_values($requestCategoryIds));

            // Bulk delete existing prices and group discounts
            $this->packageService->bulkDeleteExistingData($trip);

            //also delete package data
            $trip->packages()->delete();

            // Process prices in chunks
            foreach ($request->pricing as $price) {
                // Validate category and pricing
                if (!array_key_exists($price['for'], $categoryArray)) {
                    continue;
                }

                // Create trip price individually to trigger cache events
                $tripPrice = TripPrice::create([
                    'trip_id' => $trip->id,
                    'trip_price_category_id' => $categoryArray[$price['for']],
                    'is_default' => $tripPriceCategory->slug === $price['for'],
                    'selling_price' => $price['sellingPrice'],
                    'selling_type' => $price['sellingType'],
                    'crossed_price' => $price['crossedPrice'],
                    'min_pax' => $price['minPax'],
                    'max_pax' => $price['maxPax'],
                    'has_group_discount' => $price['groupDiscountEnabled'],
                    'group_discount_type' => $price['groupDiscountType']
                ]);

                // Ensure trip has at least one date
                $this->packageService->ensureTripHasDate($trip);

                // Create trip date prices
                $tripDates = TripDate::with('prices')
                    ->where('trip_id', $trip->id)
                    ->get();

                foreach ($tripDates as $tripDate) {
                    $categoryPrice = $tripDate->prices
                        ->where('trip_price_category_id', $categoryArray[$price['for']])
                        ->first();

                    // Create TripDatePrice if it doesn't exist for this category
                    if (!$categoryPrice) {
                        TripDatePrice::create([
                            'trip_date_id' => $tripDate->id,
                            'trip_price_category_id' => $categoryArray[$price['for']],
                            'selling_price' => $price['sellingPrice'],
                            'selling_type' => $price['sellingType'],
                            'crossed_price' => $price['crossedPrice'],
                            'group_discount_type' => $price['groupDiscountType'],
                            'has_group_discount' => false
                        ]);
                    }
                }

                // Create group discounts
                if ($price['groupDiscountEnabled']) {
                    if ($price['groupDiscountType'] === GroupDiscountType::GROUP_RANGE_DISCOUNT->value) {
                        foreach ($price['discounts'] as $discount) {
                            TripGroupDiscount::create([
                                'discountable_id' => $tripPrice->id,
                                'discountable_type' => TripPrice::class,
                                'min_person' => $discount['min'],
                                'max_person' => $discount['max'],
                                'price' => $discount['amount']
                            ]);
                        }
                    }

                    if ($price['groupDiscountType'] === GroupDiscountType::GROUP_SIZE_DISCOUNT->value) {
                        foreach ($price['groupSizeDiscounts'] as $discount) {
                            TripGroupDiscount::create([
                                'discountable_id' => $tripPrice->id,
                                'discountable_type' => TripPrice::class,
                                'group_name' => $discount['group_name'],
                                'min_person' => $discount['group_size'],
                                'max_person' => $discount['group_size'],
                                'price' => $discount['amount']
                            ]);
                        }
                    }
                }
            }

            $tripUpdateData = [
                'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
                'deposit_type' => $request->deposit_type,
                'deposit_value' => $request->deposit_value,
                'package_type' => TripPackageType::SINGLE->value,
                'primary_trip_price_category_id' => $tripPriceCategory->id
            ];

            if ($request->has('is_deposit_amount_enabled')) {
                $tripUpdateData['is_deposit_amount_enabled'] = booleanValToNum($request->is_deposit_amount_enabled);
            }
            if ($request->has('published_on') && $request->published_on) {
                $tripUpdateData['published_on'] = $request->published_on;
            }

            // Update trip publication and deposit details
            $trip->update($tripUpdateData);
            DB::commit();
            if (!$trip->wasChanged()) {
                app(TripCacheService::class)->updateCache($trip);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Trip price creation failed: ' . $e->getMessage());
            return ApiResponse::error([], 'An error occurred while saving the trip prices');
        }

        return ApiResponse::created('Tour price and discount created');
    }

    /**
     * Delete TripPrice, TripDatePrice records and their group discounts for categories that are no longer in the request
     */
    private function deleteRemovedCategoryPrices(Trip $trip, array $keepCategoryIds): void
    {
        // Get TripPrice IDs for categories that should be removed
//        $tripPriceIdsToDelete = $trip->prices()
//            ->whereNotIn('trip_price_category_id', $keepCategoryIds)
//            ->pluck('id')
//            ->toArray();
//
//        if (!empty($tripPriceIdsToDelete)) {
//            // Delete group discounts for the prices being removed
//            TripGroupDiscount::where('discountable_type', TripPrice::class)
//                ->whereIn('discountable_id', $tripPriceIdsToDelete)
//                ->delete();
//
//            // Delete the trip prices themselves
//            TripPrice::whereIn('id', $tripPriceIdsToDelete)->delete();
//        }

        // Get all trip dates for this trip
        $tripDateIds = $trip->dates()->pluck('id')->toArray();

        if (!empty($tripDateIds)) {
            $tripDatePriceIdsToDelete = TripDatePrice::whereIn('trip_date_id', $tripDateIds)
                ->whereNotIn('trip_price_category_id', $keepCategoryIds)
                ->pluck('id')
                ->toArray();

            // Delete group discounts for the date prices being removed
            TripGroupDiscount::where('discountable_type', TripDatePrice::class)
                ->whereIn('discountable_id', $tripDatePriceIdsToDelete)
                ->delete();

            // Delete TripDatePrice records for categories not in the request
            TripDatePrice::whereIn('trip_date_id', $tripDateIds)
                ->whereNotIn('trip_price_category_id', $keepCategoryIds)
                ->delete();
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
            if (
                count($price['discounts']) > 0 &&
                $price['groupDiscountType'] === GroupDiscountType::GROUP_RANGE_DISCOUNT->value
            ) {
                foreach ($price['discounts'] as $discount) {
                    $groupDiscounts[$categoryId][] = [
                        'min_person' => $discount['min'],
                        'max_person' => $discount['max'],
                        'price' => $discount['amount']
                    ];
                }
            }

            if (
                count($price['groupSizeDiscounts']) > 0 &&
                $price['groupDiscountType'] === GroupDiscountType::GROUP_SIZE_DISCOUNT->value
            ) {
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
