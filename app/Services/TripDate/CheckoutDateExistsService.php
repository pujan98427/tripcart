<?php

namespace App\Services\TripDate;

use App\Services\RRule\Recurrence;
use Carbon\Carbon;

class CheckoutDateExistsService
{
    public static ?Carbon $startDate = null;

    public static ?string $frequency = null;

    public static array $frequencyFrom = [];

    public static ?Carbon $endDate = null;

    public static function setStartDate(Carbon|string $date): static
    {
        if (!$date instanceof Carbon) {
            static::$startDate = Carbon::parse($date);
        } else {
            static::$startDate = $date;
        }

        return new static;
    }

    public static function setEndDate(Carbon|string $date): static
    {
        if (!$date instanceof Carbon) {
            static::$endDate = Carbon::parse($date);
        } else {
            static::$endDate = $date;
        }

        return new static;
    }

    public static function setFrequency(string $repeats): static
    {
        $decoded = json_decode($repeats);

        static::$frequency = property_exists($decoded, 'in') ? $decoded->in : null;
        static::$frequencyFrom = property_exists($decoded, 'when') ? $decoded->when : [];

        return new static;
    }

    /**
     * Checks if a given date falls within a recurring schedule.
     *
     * @param string $date
     * @return boolean
     */
    public static function check(string $date): bool
    {
        $recurrence = new Recurrence();

        $recurrence->setStartDate(static::$startDate);
        $recurrence->setFrequency(static::$frequency);
        $recurrence->setFrequencyFrom(static::$frequencyFrom);
        $recurrence->setEndTo(static::$endDate);

        $recurringDate = $recurrence->getOccurrences();

        if (in_array($date, $recurringDate)) {
            return true;
        }

        return false;
    }
}
