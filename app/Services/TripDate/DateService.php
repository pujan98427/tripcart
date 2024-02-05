<?php

namespace App\Services\TripDate;


use App\Models\Agency;
use App\Models\TripDate;
use App\Services\Dates\DatePeriodService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;


class DateService extends RepeatDateService
{
    public static int $bufferDuration = 0;

    public static ?string $bufferDurationType = '';

    /**
     * @throws \Exception
     */
    public static function dates(string|int $id)
    {
        $datePeriods = new DatePeriodService();

        try {
            $selectionDate = $datePeriods
                ->setStartDate(now())
                ->setEndDate(now()->addMonths(config('travel-saas-agent.trip_date_allowed_months')))
                ->periods('1 month')
                ->map(function ($selection, $index) {
                    return [
                        'label' => $selection,
                        'href' => '#' . strtolower(str_replace(' ', '', $selection)),
                        'current' => $index === 0
                    ];
                })->toArray();
        } catch (\Exception $e) {
            return throw new \Exception($e->getMessage());
        }

        $dates = TripDate::query()
            ->where('trip_id', $id)
            ->where('starting_at', '<=', $datePeriods->stringDateToParse($datePeriods->endDate)->endOfDay())
            ->get();

        return [
            'selectors' => $selectionDate,
            'dates' => static::expandDates($dates)
        ];
    }

    public static function setDuration(?int $duration, string $type = 'day'): static
    {
        parent::$duration = $duration;
        parent::$durationType = strtolower($type);

        return new static;
    }

    public static function setBufferTime(?string $bufferTime): static
    {
        $decodedBufferTime = json_decode($bufferTime);

        static::$bufferDuration = property_exists($decodedBufferTime, 'time') ? (int)abs($decodedBufferTime->time) : 0;
        static::$bufferDurationType = property_exists($decodedBufferTime, 'duration') ? strtolower($decodedBufferTime->duration) : '';

        return new static;
    }

    public static function queryDomain(int $userId): static
    {
        $agency = Agency::where('user_id', $userId)
            ->first('domain');

        parent::$domain = $agency->domain;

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

    private static function expandDates(TripDate|Collection|null $dates): array
    {
        $expandedDates = collect();

        if (!$dates) {
            return $expandedDates;
        }

        $dates->each(function ($date) use (&$expandedDates) {
            if (!$date->repeat_enabled && $date->starting_at->gte(now())) {
                $expandedDates->push(static::provisionDatePrice($date->id)->straightDate($date->starting_at, $date->slug, $date->total_pax));
            }
            if ($date->repeat_enabled) {
                $expandedDates->push(...static::provisionDatePrice($date->id)->repeatedDate($date));
            }
        });

        $expandedDates = $expandedDates->reject(null)
            ->sortBy([fn(array $a, array $b) => Carbon::parse($a['start']['date']) <=> Carbon::parse($b['start']['date'])]);

        $sortingDate = [];

        foreach ($expandedDates as $d) {
            $arrayKeyToFeed = $d['start']['arrange'];

            $sortingDate[$arrayKeyToFeed][] = $d;
        }

        return array_column($sortingDate, null);
    }
}
