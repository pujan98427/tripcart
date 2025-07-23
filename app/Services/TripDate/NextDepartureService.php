<?php

namespace App\Services\TripDate;


use App\Models\Agency;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripPrice;
use App\Services\BlockDateService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;


class NextDepartureService extends NextDepartureRepeatDateService
{
    public static int $bufferDuration = 0;
    public static int $limit = 2;

    public static ?string $bufferDurationType = '';

    /**
     * Returns array containing departure dates and their selectors.
     *
     * @param string|int $id
     * @throws \Exception
     */
    public static function dates(string|int $id, $limit=2)
    {
        static::$limit = $limit;
        $trip = Trip::with([
            'packages:id,name,slug,is_default,trip_id',
            'defaultCategoryPrice',
        ])
            ->where('id', $id)
            ->first();

        $dates = TripDate::query()
            ->with([
                'prices.groupDiscounts',
                'timeSlot',
                'prices.priceCategory',
                'prices.tripPackage:id,slug',
                'trip:id,slug,type,package_type',
                'trip.defaultCategoryPrice',
                'defaultCategoryPrice:id,selling_price,crossed_price,group_discount_type,trip_date_id',
                'defaultCategoryPrice.groupDiscounts:id,price,group_name',
            ])
            ->where('trip_id', $id)
            ->where('starting_at', '<=', now()->addMonths(config('travel-saas-agent.trip_date_allowed_months')))
            ->get();

        return static::expandDates($trip, $dates);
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
     * Returns sorted dates from trip departure dates.
     *
     * @param TripDate|Collection|null $dates
     * @return array
     */
    private static function expandDates($trip, TripDate|Collection|null $dates, bool $hasGroupDiscount = false): array
    {
        $expandedDates = collect();

        if (!$dates) {
            return [];
        }

        $startingDateAfterBuffer = static::$bufferDurationType == 'day' ? now()->addDays(static::$bufferDuration ) : now()->addHours(static::$bufferDuration);
        $dates->each(function ($date) use (&$expandedDates, &$hasGroupDiscount, $startingDateAfterBuffer, $trip) {
//            $date->prices->each(function ($_date) use (&$hasGroupDiscount){
//                if(count($_date->groupDiscounts) > 0 && !$hasGroupDiscount){
//                    $hasGroupDiscount = true;
//                }
//            });
            if (!$date->repeat_enabled && (static::$bufferDuration == 0 || $date->starting_at->gte($startingDateAfterBuffer))) {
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
                $expandedDates->push(static::provisionDatePrice($date)->straightDate($date->starting_at, $date, $trip, $bookedSeats));
            }
            if ($date->repeat_enabled) {
                $expandedDates->push(...static::provisionDatePrice($date)->repeatedDate($date, $trip, $hasGroupDiscount));
            }
        });

        // Remove dates that are before the buffer duration
        $startingDateAfterBuffer = Carbon::parse($startingDateAfterBuffer)->startOfDay(); // Set time to start of day for accurate comparison
        $expandedDates = $expandedDates->filter(function ($expandedDate) use ($startingDateAfterBuffer) {
            return Carbon::parse($expandedDate['start']['start_at'])->startOfDay()->gte($startingDateAfterBuffer);
        });

        $blockDateService = new BlockDateService();
        $expandedDates = $blockDateService->getUnBlockedDatesOnly($expandedDates, $trip);
        $expandedDates = $expandedDates->reject(null)
            ->sortBy([fn (array $a, array $b) => Carbon::parse($a['start']['date']) <=> Carbon::parse($b['start']['date'])]);
        $sortedDates = $expandedDates->sortBy(function ($date) { return $date['date']; });

        return $sortedDates->take(static::$limit)->toArray();
    }
}
