<?php

namespace App\Services\TripDate;


use App\Models\Agency;
use App\Models\TripDate;
use App\Models\TripPrice;
use App\Services\BlockDateService;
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

        $tripHasGroupDiscount = TripPrice::query()
            ->where('trip_id', $id)
            ->where('has_group_discount', true)
            ->exists();

        $expandedDate = static::expandDates($dates, $tripHasGroupDiscount);
        dd($expandedDate["Jan 2025"]);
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
     * Returns sorted dates from trip departure dates.
     *
     * @param TripDate|Collection|null $dates
     * @return array
     */
    private static function expandDatesOld(TripDate|Collection|null $dates, bool $hasGroupDiscount = false): array
    {
        $expandedDates = collect();

        if (!$dates) {
            return [];
        }
        $startingDateAfterBuffer = static::$bufferDurationType == 'day' ? now()->addDays(static::$bufferDuration ) : now()->addHours(static::$bufferDuration);
        $dates->each(function ($date) use (&$expandedDates, &$hasGroupDiscount, $startingDateAfterBuffer) {
            $date->prices->each(function ($_date) use (&$hasGroupDiscount){
                if(count($_date->groupDiscounts) > 0 && !$hasGroupDiscount){
                    $hasGroupDiscount = true;
                }
            });
            if (!$date->repeat_enabled && (static::$bufferDuration == 0 || $date->starting_at->gte($startingDateAfterBuffer))) {
                $expandedDates->push(static::provisionDatePrice($date->id)->straightDate($date->starting_at, $date->slug, $date->total_pax, $hasGroupDiscount));
            }
            if ($date->repeat_enabled) {
                $expandedDates->push(...static::provisionDatePrice($date->id)->repeatedDate($date, $hasGroupDiscount));
            }
        });

        // Remove dates that are before the buffer duration
        $startingDateAfterBuffer = Carbon::parse($startingDateAfterBuffer)->startOfDay(); // Set time to start of day for accurate comparison
        $expandedDates = $expandedDates->filter(function ($expandedDate) use ($startingDateAfterBuffer) {
            return Carbon::parse($expandedDate['start']['start_at'])->startOfDay()->gte($startingDateAfterBuffer);
        });


        $blockDateService = new BlockDateService();
        $expandedDates = $blockDateService->getUnBlockedDatesOnly($expandedDates, static::$tripSlug);
        $expandedDates = $expandedDates->reject(null)
            ->sortBy([fn (array $a, array $b) => Carbon::parse($a['start']['date']) <=> Carbon::parse($b['start']['date'])]);

        $sortingDate = [];

        foreach ($expandedDates as $d) {
            $arrayKeyToFeed = $d['start']['arrange'];

            $sortingDate[$arrayKeyToFeed][] = $d;
        }

        return $sortingDate;
    }

    /**
     * Expands and processes trip dates, handling both single and repeating dates
     * while respecting buffer periods and group discounts.
     *
     * @param TripDate|Collection|null $dates Collection of trip dates to process
     * @param bool $hasGroupDiscount Flag indicating if group discounts exist
     * @return array Processed and sorted dates grouped by arrangement
     */
    private static function expandDates(TripDate|Collection|null $dates, bool $hasGroupDiscount = false): array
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
        $dates->each(function ($date) use (&$expandedDates, &$hasGroupDiscount, $bufferDate) {
            // Check for group discounts
            if (!$hasGroupDiscount) {
                $hasGroupDiscount = $date->prices->contains(function ($price) {
                    return $price->groupDiscounts->isNotEmpty();
                });
            }

            $dateProcessor = static::provisionDatePrice($date->id);

            // Handle non-repeating dates
            if (!$date->repeat_enabled) {
                if (static::$bufferDuration === 0 || $date->starting_at->gte($bufferDate)) {
                    $expandedDates->push(
                        $dateProcessor->straightDate(
                            $date->starting_at,
                            $date->slug,
                            $date->total_pax,
                            $hasGroupDiscount
                        )
                    );
                }
                return;
            }

            // Handle repeating dates
            $expandedDates->push(...$dateProcessor->repeatedDate($date, $hasGroupDiscount));
        });

        // Filter out dates before buffer period
        $expandedDates = $expandedDates
            ->filter(fn ($date) => Carbon::parse($date['start']['start_at'])
                ->startOfDay()
                ->gte($bufferDateStart));

        // Process blocked dates
        $blockDateService = new BlockDateService();
        $expandedDates = $blockDateService
            ->getUnBlockedDatesOnly($expandedDates, static::$tripSlug)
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
