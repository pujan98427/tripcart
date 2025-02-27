<?php

namespace App\Http\Controllers\Trip;

use App\Enums\GroupDiscountType;
use App\Enums\TripPackageType;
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
    public function getPackageType(string $slug): JsonResponse
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }

        return ApiResponse::success(['type' => $trip->packages->count() ? TripPackageType::MULTIPLE->value : TripPackageType::SINGLE->value]);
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
            $this->packageService->bulkDeleteExistingData($trip);
            
            //also delete package data
            $trip->packages()->delete();

            $tripPrices = [];
            $tripDatePrices = [];
            $groupDiscounts = [];

            // Process prices in chunks
            foreach ($request->pricing as $key => $price) {
                // Validate category and pricing
                if (!array_key_exists($price['for'], $categoryArray)) {
                    continue;
                }

                if (!empty($price['crossedPrice']) && ($price['crossedPrice'] <= $price['sellingPrice'])) {
                    return response()->json(['errors' => ["pricing.{$key}.sellingPrice" => ["Crossed price cannot be less than or equal to selling price for {$price['for']}"]]], 422);
                }

                // Create trip price individually to trigger cache events
                $tripPrice = TripPrice::create([
                    'trip_id' => $trip->id,
                    'trip_price_category_id' => $categoryArray[$price['for']],
                    'is_default' => $defaultCategory->slug === $price['for'],
                    'selling_price' => $price['sellingPrice'],
                    'selling_type' => $price['sellingType'], 
                    'crossed_price' => $price['crossedPrice'],
                    'min_pax' => $price['minPax'],
                    'max_pax' => $price['maxPax'],
                    'has_group_discount' => $price['groupDiscountEnabled'],
                    'group_discount_type' => $price['groupDiscountType']
                ]);

                // Ensure trip has at least one date
                $this->ensureTripHasDate($trip);

                // Create trip date prices
                $tripDates = TripDate::where('trip_id', $trip->id)->get();
                foreach ($tripDates as $tripDate) {
                    $existingPrice = TripDatePrice::where('trip_date_id', $tripDate->id)
                        ->where('trip_price_category_id', $categoryArray[$price['for']])
                        ->first();

                    if (!$existingPrice) {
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

            // Update trip publication and deposit details
            $trip->update([
                'is_published' => booleanValToNum($request->is_published),
                'deposit_type' => $request->deposit_type,
                'deposit_value' => $request->deposit_value
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Trip price creation failed: ' . $e->getMessage());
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
                'cutoff_time' => null,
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
