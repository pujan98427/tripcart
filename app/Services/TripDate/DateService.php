<?php

namespace App\Services\TripDate;


use App\Models\Agency;
use App\Models\BlockDate;
use App\Models\TripDate;
use App\Models\TripPrice;
use App\Services\Dates\DatePeriodService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;


class DateService extends RepeatDateService
{
    public static int $bufferDuration = 0;

    public static ?string $bufferDurationType = '';

    /**
     * Returns array containing departure dates and their selectors.
     *
     * @param string|int $id
     * @throws \Exception
     */
    public static function dates(string|int $id)
    {
        $dates = TripDate::query()
            ->with(['prices' => fn ($query) => $query->with('groupDiscounts')])
            ->where('trip_id', $id)
            ->where('starting_at', '<=', now()->addMonths(config('travel-saas-agent.trip_date_allowed_months')))
            ->get();

        $tripGroupDiscounts = TripPrice::query()
                                ->where('trip_id', $id)
                                ->pluck('has_group_discount')
                                ->toArray();

        $tripHasGroupDiscount = collect($tripGroupDiscounts)->contains(true);

        $expandedDate = static::expandDates($dates, $tripHasGroupDiscount, $id);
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
    private static function expandDates(TripDate|Collection|null $dates, bool $hasGroupDiscount = false, $tripId = null): array
    {
        $expandedDates = collect();

        if (!$dates) {
            return [];
        }
        $dates->each(function ($date) use (&$expandedDates, &$hasGroupDiscount) {
            $date->prices->each(function ($_date) use (&$hasGroupDiscount){
                if(count($_date->groupDiscounts) > 0 && !$hasGroupDiscount){
                    $hasGroupDiscount = true;
                }
            });
            $startingDateAfterBuffer = static::$bufferDurationType == 'day' ? now()->addDays(static::$bufferDuration) : now()->addHours(static::$bufferDuration);
            if (!$date->repeat_enabled && $date->starting_at->gte($startingDateAfterBuffer)) {
                $expandedDates->push(static::provisionDatePrice($date->id)->straightDate($date->starting_at, $date->slug, $date->total_pax, $hasGroupDiscount));
            }
            if ($date->repeat_enabled) {
                $expandedDates->push(...static::provisionDatePrice($date->id)->repeatedDate($date, $hasGroupDiscount));
            }
        });

        // Fetch global block dates for the current agency
        $globalBlockDates = BlockDate::select(['start_date', 'end_date', 'repeat_every_year'])
            ->where('agency_id', agency('id'))
            ->where('is_global', true)
            ->get();

        // Fetch trip-specific block dates for the current agency and trip
        $tripBlockDates = BlockDate::select(['start_date', 'end_date', 'repeat_every_year'])
            ->where('agency_id', agency('id'))
            ->where('trip_id', $tripId)
            ->where('is_global', false)
            ->get();

        // Combine global and trip-specific block dates into a single collection
        $blockDates = collect($globalBlockDates)->merge($tripBlockDates);

        // Iterate over each expanded date and filter out dates that fall within the block dates
        foreach ($expandedDates as $expandedDate) {
            $currentStartDate = Carbon::parse($expandedDate['start']['start_at']);

            foreach ($blockDates as $blockDate) {
                $blockStartDate = Carbon::parse($blockDate->start_date);
                $blockEndDate = Carbon::parse($blockDate->end_date);

                // Handle dates with "repeat every year" enabled
                $currentRepeatedStartDate = $blockDate->repeat_every_year 
                    ? $currentStartDate->format('Y') . '-' . $blockStartDate->format('m-d') 
                    : null;

                $currentRepeatedEndDate = $blockDate->repeat_every_year 
                    ? $currentStartDate->format('Y') . '-' . $blockEndDate->format('m-d') 
                    : null;

                // Check if the current start date falls within the block date range
                if ($currentStartDate->between($blockStartDate, $blockEndDate)) {
                    $expandedDates = $expandedDates->reject(function ($expandedDate) use ($blockStartDate, $blockEndDate) {
                        $dateToCheck = Carbon::parse($expandedDate['start']['start_at']);
                        return $dateToCheck->between($blockStartDate, $blockEndDate);
                    });
                    break;
                }

                // Check if the current start date falls within a repeated block date range
                if ($currentRepeatedStartDate && $currentRepeatedEndDate && $currentStartDate->between($currentRepeatedStartDate, $currentRepeatedEndDate)) {
                    $expandedDates = $expandedDates->reject(function ($expandedDate) use ($currentRepeatedStartDate, $currentRepeatedEndDate) {
                        $dateToCheck = Carbon::parse($expandedDate['start']['start_at']);
                        return $dateToCheck->between($currentRepeatedStartDate, $currentRepeatedEndDate);
                    });
                    break;
                }
            }
        }
        $expandedDates = $expandedDates->reject(null)
            ->sortBy([fn (array $a, array $b) => Carbon::parse($a['start']['date']) <=> Carbon::parse($b['start']['date'])]);

        $sortingDate = [];

        foreach ($expandedDates as $d) {
            $arrayKeyToFeed = $d['start']['arrange'];

            $sortingDate[$arrayKeyToFeed][] = $d;
        }

        return $sortingDate;
    }
}
