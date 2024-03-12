<?php


namespace App\Services\Dates;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class DatePeriodService extends DateService
{
    /**
     * Generate date range between two dates.
     *
     * @param string $periodSeparator - Range separation
     * @param string $periodFormat
     * @throws \Exception
     */
    public function periods(string $periodSeparator = '1 day', string $periodFormat = 'M Y'): Collection
    {
        $intervals = collect();

        if ($this->endDate === '') {
            throw new \Exception('Provide end date for generating date periods');
        }

        if ($this->endDate instanceof Carbon) {
            $this->endDate = $this->carbonDateToString($this->endDate);
        }

        if ($this->startDate instanceof Carbon) {
            $this->startDate = $this->carbonDateToString($this->startDate);
        }

        $periods = CarbonPeriod::create($this->startDate, $periodSeparator, $this->endDate);

        foreach ($periods as $period) {
            $intervals->push($period->format($periodFormat));
        }

        return $intervals;
    }
}
