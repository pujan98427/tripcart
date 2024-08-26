<?php

namespace App\Services\Email;

use Carbon\Carbon;
use DateTime;

class DelayDateTimeService
{
    public static string $timestamp = '';

    public static int $appendTime = 1;

    public static string $startTime = '';

    public static string $endTime = '';

    public static string $timezone = '';

    public static array $excludeDays = [];

    public static array $units = [
        'minutes',
        'minute',
        'hours',
        'hour',
        'days',
        'day',
        'months',
        'month'
    ];

    /**
     * Relative time provider
     * @param  string  $time
     * @return static
     * @example - current time or previous sequence time
     */
    public static function timestamp(string $time): static
    {
        static::$timestamp = $time;

        return new static;
    }

    /**
     * Time duration to create future date
     *
     * @param string|integer $time
     * @return static
     */
    public static function specifyTime(string|int $time): static
    {
        static::$appendTime = (int) $time;

        return new static;
    }

    /**
     * Specific timezone to consider while generating datetime
     *
     * @param string $timezone
     * @return static
     */
    public static function specifyTimeZone(string $timezone): static
    {
        static::$timezone = $timezone;

        return new static;
    }

    /**
     * Specify days to exclude
     *
     * @param array $exclude
     * @return static
     */
    public static function daysToExclude(array $exclude): static
    {
        static::$excludeDays = $exclude;

        return new static;
    }

    /**
     * Generate timestamp using unit
     *
     * @param  string  $timeUnit
     * @return boolean|string
     */
    public static function generate(string $timeUnit): bool|string
    {
        if (!in_array($timeUnit, static::$units, true)) {
            return false;
        }

        $date = Carbon::parse(static::$timestamp);
        if (static::$timezone) {
            $date->tz(static::$timezone);
        }

        if (!static::isWithinTimeFrame($date) && in_array($timeUnit, ['day', 'days', 'months', 'month'])) {
            $date = static::convertToWithInTimeFrame($date);
        }

        $providedDate = match (strtolower($timeUnit)) {
            'minutes', 'minute' => $date->addMinutes(static::$appendTime),
            'hours', 'hour' => $date->addHours(static::$appendTime),
            'days', 'day' => $date->addDays(static::$appendTime),
            'months', 'month' => $date->addMonths(static::$appendTime)
        };

        if (!static::isWithinTimeFrame($providedDate) && in_array($timeUnit, ['minutes', 'minute', 'hours', 'hour'])) {
            $providedDate = static::convertToWithInTimeFrame($providedDate);
        }

        $date = new DateTime();
        $timezone = $date->getTimezone();

        if ((count(static::$excludeDays) < 1)) {
            return $providedDate->setTimezone($timezone->getName());
        }

        return static::excludeDays($providedDate->setTimezone($timezone->getName()));
    }

    /**
     * Exclude specified days when generating the datetime
     *
     * @param array $exclude
     * @param Carbon $date
     * @return Carbon
     */
    private static function excludeDays(Carbon $date): Carbon
    {
        while (in_array(strtoupper($date->format('D')), static::$excludeDays, true)) {
            $date->addDay();
        }
        return $date;
    }

    /**
     * Specify the window of time for the day
     *
     * @param string $startTime
     * @param string $endTime
     * @return DelayDateTimeService
     */
    public static function setTimeFrame(string $startTime, string $endTime): DelayDateTimeService
    {
        static::$startTime = self::parseToContinentalTime($startTime);
        static::$endTime = self::parseToContinentalTime($endTime);

        return new static;
    }

    /**
     * Parse time to 24 hour format
     * ? Convert time string (e.g., '6:00 AM' or '5:00 PM') to a 24-hour time format (e.g., '06:00' or '17:00')
     * @param string $timeString
     * @return string
     */
    public static function parseToContinentalTime(string $timeString): string
    {
        $time = DateTime::createFromFormat('h:i A', $timeString);

        return $time ? $time->format('H:i') : '';
    }

    /**
     * Checks the time is with in window of time
     *
     * @param Carbon $date
     * @return boolean
     */
    public static function isWithinTimeFrame(Carbon $date): bool
    {
        if (!static::$startTime || !static::$endTime) {
            return true;
        }

        $time = self::parseToContinentalTime($date->format('h:i A'));

        return ($time >= static::$startTime && $time <= static::$endTime);
    }

    public static function convertToWithInTimeFrame(Carbon $time): Carbon
    {
        $explodedStart = static::segregateHourAndMinutesFromContinentalTime(static::$startTime);
        $start = Carbon::create($time->year, $time->month, $time->day, $explodedStart[0], $explodedStart[1], 0);

        $explodedEnd = static::segregateHourAndMinutesFromContinentalTime(static::$endTime);
        $end = Carbon::create($time->year, $time->month, $time->day, $explodedEnd[0], $explodedEnd[1], 0);

        if (static::$timezone) {
            $start->tz(static::$timezone);
            $end->tz(static::$timezone);
        }

        if ($time->between($start, $end)) {
            return $time;
        }

        if ($time->gt($end)) {
            $time = $time->addDay();
            $start = $start->addDay();
            $diff = $start->diffInMinutes($time);
            $subMinutes = $diff - rand(4, 14);
            return $time->subMinutes($subMinutes);
        }

        if ($time->lt($start)) {
            $diff = $start->diffInMinutes($time);
            $addMinutes = $diff + rand(4, 12);
            return $time->addMinutes($addMinutes);
        }
    }

    /**
     * Break military time and convert them to array
     *
     * @param string $time
     * @return array
     */
    private static function segregateHourAndMinutesFromContinentalTime(string $time): array
    {
        $exploded =  explode(':', $time);

        return [(int) $exploded[0] ?? 0, (int) $exploded[1] ?? 0];
    }
}
