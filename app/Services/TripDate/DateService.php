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

        $tripGroupDiscounts = TripPrice::query()
                                ->where('trip_id', $id)
                                ->pluck('has_group_discount')
                                ->toArray();

        $tripHasGroupDiscount = collect($tripGroupDiscounts)->contains(true);

        $expandedDate = static::expandDates($dates, $tripHasGroupDiscount);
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
    private static function expandDates(TripDate|Collection|null $dates, bool $hasGroupDiscount = false): array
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
}
