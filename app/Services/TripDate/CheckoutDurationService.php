<?php

namespace App\Services\TripDate;


use Illuminate\Support\Collection;
use Carbon\Carbon;

class CheckoutDurationService
{
    public static function generate(string $date, null|string|int $duration, string $durationType = 'day'): Collection
    {
        $date = Carbon::parse($date);
        $startDate = $date->format('d M, Y');
        
        if (strtolower($durationType) === 'day') {
            $endDate = $date->addDays($duration ?? 0);
        }

        if (strtolower($durationType) === 'hour') {
            $endDate = $date->addHours($duration ?? 0);
        }

        return collect([
            'start' => $startDate,
            'end' => $endDate->format('d M, Y')
        ]);
    }
}