<?php

namespace App\Services\RRule;

use App\Enums\DateRepeatInEnum;
use Carbon\Carbon;

class Recurrence
{
    public string $frequency = 'daily';
    public string $cutoffType = 'day';
    public string $cutoffTime = '';

    public array $frequencyFrom = [];

    public ?Carbon $startFrom = null;

    public ?Carbon $endTo = null;

    public array $occurrences = [];

    public function setFrequency(string $frequency): void
    {
        $this->frequency = $frequency;
    }
    public function setCutoffTime($cutoffTime=0): void
    {
        $this->cutoffTime = $cutoffTime;
    }
     public function setCutoffType(string $cutoffType): void
    {
        $this->cutoffType = $cutoffType;
    }

    public function setFrequencyFrom(array $from): void
    {
        $this->frequencyFrom = $from;
    }

    public function setStartDate(Carbon|string $date): void
    {
        if ($date instanceof Carbon) {
            $this->startFrom = $date;
        }

        $this->startFrom = Carbon::parse($date);
    }

    public function setEndTo(Carbon|string $date): void
    {
        if ($date instanceof Carbon) {
            $this->endTo = $date;
        }

        $this->endTo = Carbon::parse($date);
    }

    /**
     * Generate recurring dates.
     *
     * @param boolean $onlyNowOrFuture Flag indicating whether to exclude past dates.
     * @return array
     */
    public function getOccurrences(bool $onlyNowOrFuture = true): array
    {
        // if($this->cutoffType === 'day'){
        //     $this->startFrom = $this->startFrom->addDays($this->cutoffTime);
        // }else if($this->cutoffType === 'hour'){
        //     $this->startFrom = $this->startFrom->addHours($this->cutoffTime);
        // }
        if ($this->frequency === DateRepeatInEnum::DAILY->value) {
            $this->dailyDateGenerator($this->startFrom, $onlyNowOrFuture);
        }

        if ($this->frequency === DateRepeatInEnum::WEEKLY->value) {
            $this->weeklyDateGenerator($this->startFrom, $onlyNowOrFuture);
        }

        if ($this->frequency === DateRepeatInEnum::MONTHLY->value) {
            $this->monthlyDateGenerator(clone $this->startFrom, $onlyNowOrFuture);
        }

        if ($this->frequency === DateRepeatInEnum::YEARLY->value) {
            $this->yearlyDateGenerator(clone $this->startFrom, $onlyNowOrFuture);
        }

        return $this->occurrences;
    }

    /**
     * Generate daily occurrence.
     *
     * @param Carbon $date The starting date for the iteration.
     * @param boolean $noPastDate Flag indicating whether to exclude past dates.
     * @return void
     */
    private function dailyDateGenerator(Carbon $date, bool $noPastDate = true): void
    {
        if ($date->lte($this->endTo)) {
            if (!$noPastDate) {
                array_push($this->occurrences, $date->format('Y-m-d'));
            }

            if ($noPastDate && $date->gte(now()->format('Y-m-d'))) {
                array_push($this->occurrences, $date->format('Y-m-d'));
            }

            $this->dailyDateGenerator($date->addDay(), $noPastDate);
        }
    }

    /**
     * Generate weekly occurrence.
     *
     * @param Carbon $date The starting date for the iteration.
     * @param boolean $noPastDate Flag indicating whether to exclude past dates.
     * @return void
     */
    private function weeklyDateGenerator(Carbon $date, bool $noPastDate): void
    {
        if ($date->lte($this->endTo)) {
            if (!$noPastDate) {
                if (in_array(strtolower($date->format('D')), $this->frequencyFrom)) {
                    array_push($this->occurrences, $date->format('Y-m-d'));
                }
            }

            if ($noPastDate && $date->gte(now()->format('Y-m-d'))) {
                if (in_array(strtolower($date->format('D')), $this->frequencyFrom)) {
                    array_push($this->occurrences, $date->format('Y-m-d'));
                }
            }

            $this->weeklyDateGenerator($date->addDay(), $noPastDate);
        }
    }

    /**
     * Generate monthly occurrence.
     *
     * @param Carbon $date The starting date for the iteration.
     * @param boolean $noPastDate Flag indicating whether to exclude past dates.
     * @return void
     */
    private function monthlyDateGenerator(Carbon $date, bool $noPastDate): void
    {
        if ($date->lte($this->endTo)) {

            if (in_array(strtolower($date->format('M')), $this->frequencyFrom)) {

                if (!$noPastDate) {
                    if ($this->startFrom->format('j') === $date->format('j')) {
                        array_push($this->occurrences, $date->format('Y-m-d'));
                    } else {
                        print_r($this->startFrom->format('d'));
                        $tDate = Carbon::parse($date->format('Y') . '-' . $date->format('m') . '-' . $this->startFrom->format('d'));

                        if ($this->startFrom->format('j') === $tDate->format('j')) {
                            array_push($this->occurrences, $tDate->format('Y-m-d'));
                        }
                    }
                }

                if ($noPastDate && $date->gte(now()->format('Y-m-d'))) {
                    if ($this->startFrom->format('j') === $date->format('j')) {
                        array_push($this->occurrences, $date->format('Y-m-d'));
                    } else {
                        $tDate = Carbon::parse($date->format('Y') . '-' . $date->format('m') . '-' . $this->startFrom->format('d'));

                        if ($this->startFrom->format('j') === $tDate->format('j')) {
                            array_push($this->occurrences, $tDate->format('Y-m-d'));
                        }
                    }
                }
            }


            $this->monthlyDateGenerator($date->addMonthNoOverflow(), $noPastDate);
        }
    }

    /**
     * Generate yearly occurrence.
     *
     * @param Carbon $date The starting date for the iteration.
     * @param boolean $noPastDate Flag indicating whether to exclude past dates.
     * @return void
     */
    private function yearlyDateGenerator(Carbon $date, bool $noPastDate): void
    {
        if ($date->lte($this->endTo)) {

            // allow past date
            if (!$noPastDate) {
                // if the day of month is exact i.e. 24 === 24
                if ($this->startFrom->format('j') === $date->format('j')) {
                    array_push($this->occurrences, $date->format('Y-m-d'));
                } else {
                    // recreate the date using the day of month from start date
                    $tDate = Carbon::parse($date->format('Y') . '-' . $date->format('m') . '-' . $this->startFrom->format('d'));

                    // if the day of month is exact i.e. 24 === 24
                    if ($this->startFrom->format('j') === $tDate->format('j')) {
                        array_push($this->occurrences, $tDate->format('Y-m-d'));
                    }
                }
            }

            if ($noPastDate && $date->gte(now()->format('Y-m-d'))) {
                if ($this->startFrom->format('j') === $date->format('j')) {
                    array_push($this->occurrences, $date->format('Y-m-d'));
                } else {
                    $tDate = Carbon::parse($date->format('Y') . '-' . $date->format('m') . '-' . $this->startFrom->format('d'));

                    if ($this->startFrom->format('j') === $tDate->format('j')) {
                        array_push($this->occurrences, $tDate->format('Y-m-d'));
                    }
                }
            }

            $this->yearlyDateGenerator($date->addYearNoOverflow(), $noPastDate);
        }
    }
}
