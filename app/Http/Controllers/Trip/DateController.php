<?php

namespace App\Http\Controllers\Trip;

use App\CacheService\TripCacheService;
use App\Enums\GroupDiscountType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\DateStoreRequest;
use App\Http\Resources\Trip\DateResource;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripDatePrice;
use App\Models\TripGroupDiscount;
use App\Models\TripPriceCategory;
use App\Models\TripTimeSlot;
use App\Response\ApiResponse;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $slug)
    {
        $trip = Trip::where('slug', $slug)
            ->select('id', 'primary_trip_price_category_id')
            ->where('agency_id', userAgency('id'))
            ->where('initial_factory', 0)
            ->first();

        if (!$trip) {
            return ApiResponse::error(message: 'Tour not found');
        }

        $prefix = Config::get('database.connections.' . \config('database.default') . '.prefix');
        $trip->load([
            'dates.prices' => function ($query) use ($trip, $prefix) {
                $query->join('trip_price_categories', 'trip_date_prices.trip_price_category_id', '=', 'trip_price_categories.id')
                    ->select("trip_date_prices.*")
                    ->orderByRaw("CASE WHEN ${prefix}trip_date_prices.trip_price_category_id = ? THEN 1 ELSE 0 END DESC", [$trip['primary_trip_price_category_id'] ?? 0])
                    ->orderBy('trip_price_categories.created_at');
            },
            'dates.prices.groupDiscounts',
            'dates.prices.tripPackage:id,slug',
            'dates.timeSlot',
            'dates.prices.priceCategory'
        ]);

        return DateResource::collection($trip->dates);
    }

    public function getPackages($slug)
    {
        $trip = Trip::where('slug', $slug)->where('agency_id', userAgency('id'))->first('id');
        if (!$trip) {
            return ApiResponse::error(message: 'Tour not found');
        }

        return response()->json($trip->packages()->select('id', 'name')->get());
    }
    public function store(string $slug, DateStoreRequest $request)
    {
        try {
            DB::beginTransaction();
            $trip = Trip::where('slug', $slug)->where('agency_id', userAgency('id'))->first();

            if (!$trip) {
                return ApiResponse::error([], 'Trip not found');
            }
            // Update trip publication status and buffer time
            $trip->fill([
                'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
                'published_on' => $request->has('published_on') && $request->published_on ? $request->published_on : $trip->published_on
            ]);
            $trip->buffer_time = json_encode([
                'time' => $request->bufferTime,
                'duration' => $request->bufferDuration
            ]);
            $trip->save();

            // Get price categories for quick access
            $categoryArray = TripPriceCategory::where('agency_id', userAgency('id'))
                ->get(['id', 'slug'])
                ->mapWithKeys(function ($category) {
                    return [$category->slug => $category->id];
                })
                ->all();

            // Process each date in the request
            foreach ($request->dates as $keyDate => $date) {
                $tripDate = TripDate::updateOrCreate(
                    [
                        'trip_id' => $trip->id,
                        'slug' =>  array_key_exists('slug', $date) ? $date['slug'] : Str::random(),
                    ],
                    [
                        'starting_at' => $date['startingDate'],
                        'total_pax' => $date['totalPax'],
                        'cutoff_time' => $request->bufferTime,
                        'cutoff_type' => $request->bufferDuration,
                        'repeat_enabled' => $date['enableRepeat'],
                        'repeats' => json_encode([
                            'in' => $date['repeatIn'],
                            'when' => $date['repeatSpecific']
                        ]),
                        'repeat_ends_at' => $date['repeatUntil'],
                    ]
                );

                // Process each pricing entry
                foreach ($date['pricing'] as $keyPrice => $price) {
                    if (!array_key_exists($price['for'], $categoryArray)) {
                        continue;
                    }

                    if (!empty($price['crossedPrice']) && ($price['crossedPrice'] <= $price['sellingPrice'])) {
                        return response()->json(['errors' => ["dates.{$keyDate}.pricing.{$keyPrice}.sellingPrice" => ["Crossed price cannot be less than or equal to selling price"]]], 422);
                    }

                    $tripDatePrice = TripDatePrice::updateOrCreate(
                        [
                            'trip_date_id'           => $tripDate->id,
                            'trip_price_category_id' => $categoryArray[$price['for']],
                            'trip_package_id'     => $price['tripPackageId'],
                        ],
                        [
                            'selling_price'       => $price['sellingPrice'],
                            'selling_type'        => $price['sellingType'],
                            'group_discount_type' => $price['groupDiscountType'],
                            'crossed_price'       => $price['crossedPrice'] ?? null,
                            'has_group_discount'  => $price['isSellingPriceChanged'],
                        ]
                    );

                    if ($price['isSellingPriceChanged']) {
                        // remove the existing group discounts and add new ones
                        TripGroupDiscount::where('discountable_type', TripDatePrice::class)
                            ->where('discountable_id', $tripDatePrice->id)
                            ->delete();

                        foreach ($price['discounts'] as $discount) {
                            if ($price["groupDiscountType"] == GroupDiscountType::GROUP_RANGE_DISCOUNT->value) {
                                TripGroupDiscount::create(
                                    [
                                        'discountable_type' => TripDatePrice::class,
                                        'discountable_id'   => $tripDatePrice->id,
                                        'min_person'        => $discount['min'],
                                        'max_person'        => $discount['max'],
                                        'price'             => $discount['amount'],
                                    ]
                                );
                            }
                        }

                        foreach ($price['groupSizeDiscounts'] as $discount) {
                            if ($price["groupDiscountType"] == GroupDiscountType::GROUP_SIZE_DISCOUNT->value) {
                                TripGroupDiscount::create(
                                    [
                                        'group_name'        => $discount['group_name'],
                                        'discountable_type' => TripDatePrice::class,
                                        'discountable_id'   => $tripDatePrice->id,
                                        'min_person'        => $discount['group_size'],
                                        'max_person'        => $discount['group_size'],
                                        'price'             => $discount['amount'],
                                        'is_active'         => $discount['is_active'],
                                    ]
                                );
                            }
                        }
                    }
                }

                // Update or create time slots
                TripTimeSlot::updateOrCreate(
                    [
                        'trip_id' => $trip->id,
                        'trip_date_id' => $tripDate->id,
                    ],
                    [
                        'time_slots' => $date['timeSlots'],
                        'is_hours_enabled' => $date['is_hours_enabled'],
                    ]
                );
            }
            DB::commit();
            if (!$trip->wasChanged()) {
                app(TripCacheService::class)->updateCache($trip);
            }
            return response()->json(['dates' => DateResource::collection($trip->dates), 'message' => 'Created successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug, string $date)
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first('id');

        if (!$trip) {
            return ApiResponse::error(message: 'Tour not found');
        }

        $date = TripDate::where('slug', $date)
            ->where('trip_id', $trip->id)
            ->first('id');

        if (!$date) {
            return ApiResponse::error(message: 'Tour date not found');
        }

        try {
            DB::beginTransaction();
            $date->timeSlot()->delete();
            $date->prices()->each(function ($price) {
                $price->groupDiscounts()->delete();
            });

            $date->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error(message: 'Failed to delete');
        }

        return ApiResponse::noContent();
    }
}
