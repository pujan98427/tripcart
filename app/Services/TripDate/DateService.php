<?php

namespace App\Services\TripDate;


use App\Models\Agency;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripPrice;
use App\Services\BlockDateService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class DateService extends RepeatDateService
{
    public static int $bufferDuration = 0;

    public static ?string $bufferDurationType = '';
    public static null|Builder|Model $tripDefaultPrice;
    /**
     * Returns array containing departure dates and their selectors.
     *
     * @param  string|int  $id
     * @return array
     */

    public static function dates(string|int $id)
    {
        $trip = Trip::with([
            'packages:id,name,slug,is_default,trip_id',
            'defaultCategoryPrice',
        ])
            ->where('id', $id)
            ->first();

        //for multiple packages, get the default package id or the first package id
        $tripDefaultPackageId = $trip->packages->where('is_default', 1)->first()?->id ?? $trip->packages->first()?->id;

        static::$tripDefaultPrice = TripPrice::with("groupDiscounts")
            ->where('trip_id', $id)
            ->where('trip_price_category_id', static::$defaultPriceCategoryId)
            ->where('trip_package_id', $tripDefaultPackageId)
            ->first();

        $prefix = Config::get('database.connections.' . \config('database.default') . '.prefix');

        $dates = TripDate::query()
            ->with([
                'timeSlot',
                'prices' => function ($query) use ($trip, $prefix) {
                    $query->join('trip_price_categories', 'trip_date_prices.trip_price_category_id', '=', 'trip_price_categories.id')
                        ->select('trip_date_prices.*')
                        ->orderByRaw("CASE WHEN ${prefix}trip_date_prices.trip_price_category_id = ? THEN 1 ELSE 0 END DESC", [$trip['primary_trip_price_category_id'] ?? 0])
                        ->orderByDesc('trip_price_categories.created_at')
                        ->with('groupDiscounts', 'priceCategory', 'tripPackage:id,slug');
                },
                'trip:id,slug,type,package_type',
                'trip.defaultCategoryPrice',
            ])
            ->where('trip_id', $id)
            ->where('starting_at', '<=', now()->addMonths(config('travel-saas-agent.trip_date_allowed_months')))
            ->get();

        $primaryCategoryId = $trip->primary_trip_price_category_id;

//        assign default price for each date based on price category
        $dates->each(function ($tripDate) use ($primaryCategoryId) {
            $tripDate->defaultCategoryPrice = $tripDate->prices->firstWhere('trip_price_category_id', $primaryCategoryId);
        });

//        static::$dates = $dates;

        $tripHasGroupDiscount = TripPrice::query()
            ->where('trip_id', $id)
            ->where('has_group_discount', true)
            ->exists();
        $expandedDate = static::expandDates($trip, $dates, $tripHasGroupDiscount);
        $expandIndex = -1;
        $selectionDate = array_map(function ($expanded) use (&$expandIndex) {
            $expandIndex++;
            return [
                'label' => $expanded,
                'href' => '#' . strtolower(str_replace(' ', '', $expanded)),
                'current' => $expandIndex === 0
            ];
        }, array_keys($expandedDate));


        return [
            'selectors' => $selectionDate,
            'dates' => array_column($expandedDate, null)
        ];
    }

    public static function setDuration(?int $duration, string $type = 'day'): static
    {
        parent::$duration = $duration ?? 0;
        parent::$durationType = strtolower($type);

        return new static;
    }

    public static function setBufferTime(?string $bufferTime): static
    {
        $decodedBufferTime = json_decode($bufferTime);

        static::$bufferDuration = $decodedBufferTime && property_exists($decodedBufferTime, 'time') ? (int)abs($decodedBufferTime->time) : 0;
        static::$bufferDurationType = $decodedBufferTime && property_exists($decodedBufferTime, 'duration') ? strtolower($decodedBufferTime->duration) : '';

        return new static;
    }

    /**
     * Query agency domain
     *
     * @param integer $agencyId
     * @return static
     */
    public static function queryDomain(int $agencyId): static
    {
        if ($agency = agency()) {
            parent::$agency = $agency;
            return new static;
        }

        $agency = Agency::where('id', $agencyId)
            ->first();

        parent::$agency = $agency;

        return new static;
    }

    public static function setDefaultPriceCategoryId(int $defaultPriceCategoryId): static
    {
        parent::$defaultPriceCategoryId = $defaultPriceCategoryId;

        return new static;
    }

    public static function setTripSlug(string $slug): static
    {
        parent::$tripSlug = $slug;

        return new static;
    }


    /**
     * Expands and processes trip dates, handling both single and repeating dates
     * while respecting buffer periods and group discounts.
     *
     * @param TripDate|Collection|null $dates Collection of trip dates to process
     * @param bool $hasGroupDiscount Flag indicating if group discounts exist
     * @return array Processed and sorted dates grouped by arrangement
     */

    private static function expandDates($trip, TripDate|Collection|null $dates, bool $hasGroupDiscount = false): array
    {
        // Early return if no dates provided
        if (!$dates) {
            return [];
        }

        // Calculate buffer date once
        $bufferDate = static::$bufferDurationType === 'day'
            ? now()->addDays(static::$bufferDuration)
            : now()->addHours(static::$bufferDuration);
        $bufferDateStart = $bufferDate->copy()->startOfDay();

        // Initialize collection for expanded dates
        $expandedDates = collect();


        // Process each date
        $dates->each(function ($date) use (&$expandedDates, &$hasGroupDiscount, $bufferDate, $dates, $trip) {
            // Check for group discounts
            if (!$hasGroupDiscount) {
                $hasGroupDiscount = $date->prices->contains(function ($price) {
                    return $price->groupDiscounts->isNotEmpty();
                });
            }
            $dateProcessor = static::provisionDatePrice($trip, $date);
//            static::$dateAvailableBookingCount = DB::table('trip_booking_status')
//                ->where([
//                    'trip_id' => $date->trip_id,
//                    'trip_date_id' => $date->id,
//                ])
//                ->get();

            // Handle non-repeating dates
            if (!$date->repeat_enabled) {
                if (static::$bufferDuration === 0 || $date->starting_at->gte($bufferDate)) {
                    $bookedSeats = DB::table('trip_booking_status')
                        ->where('trip_date_id', $date->id)
                        ->get(['booking_count', 'starts_at'])
                        ->keyBy('starts_at')
                        ->map(function ($item) {
                            return [
                                'booking_count' => $item->booking_count,
                            ];
                        })
                        ->toArray();
                    $expandedDates->push(
                        $dateProcessor->straightDate(
                            $date->starting_at,
                            $date,
                            $dates,
                            $hasGroupDiscount,
                            $bookedSeats
                        ),
                    );
                }
                return;
            }

// Handle repeating dates
            $expandedDates->push(...$dateProcessor->repeatedDate($date, $dates, $hasGroupDiscount));
        });


        // Filter out dates before buffer period
        $expandedDates = $expandedDates
            ->filter(fn ($date) => Carbon::parse($date['start']['start_at'])
                ->startOfDay()
                ->gte($bufferDateStart));

        // Process blocked dates
        $blockDateService = new BlockDateService();
        $expandedDates = $blockDateService
            ->getUnBlockedDatesOnly($expandedDates, $trip)
            ->reject(null)
            ->sortBy([
                fn (array $a, array $b) => Carbon::parse($a['start']['date'])
                    <=> Carbon::parse($b['start']['date'])
            ]);
        // Group dates by arrangement
        return $expandedDates->groupBy('start.arrange')
            ->map(fn ($group) => $group->values()->all())
            ->all();
    }

}
