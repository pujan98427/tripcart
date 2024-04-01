<?php

namespace App\Services\TripDate;


use Illuminate\Support\Collection;
use Carbon\Carbon;

class CheckoutDurationService
{
    /**
     * Generate a tour duration.
     *
     * @param string $date
     * @param null|string|integer $duration
     * @param string $durationType
     * @return Collection
     */
    public static function generate(string $date, null|string|int $duration, string $durationType = 'day'): Collection
    {
        $date = Carbon::parse($date);
        $startDate = $date->format('d M, Y (D)');

        if (strtolower($durationType) === 'day') {
            $endDate = $date->addDays($duration - 1 ?? 0);
        }

        if (strtolower($durationType) === 'hour') {
            $endDate = $date->addHours($duration - 1 ?? 0);
        }

        return collect([
            'start' => $startDate,
            'end' => $endDate->format('d M, Y (D)')
        ]);
    }
}
