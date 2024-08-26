<?php

namespace App\Services\Dates;

use Carbon\Carbon;

class DateService
{
    public string|Carbon $startDate = '';

    public string|Carbon $endDate = '';

    public string $format = 'Y-m-d';

    public function setStartDate(string|Carbon $date): DateService
    {
        $this->startDate = $date;

        return $this;
    }

    public function setEndDate(string|Carbon $date): DateService
    {
        $this->endDate = $date;

        return $this;
    }

    public function setFormat(string $format = 'Y-m-d'): DateService
    {
        $this->format = $format;

        return $this;
    }

    public function stringDateToParse(string $date): Carbon
    {
        return Carbon::parse($date);
    }

    public function carbonDateToString(Carbon $date): string
    {
        return $date->format($this->format);
    }
}