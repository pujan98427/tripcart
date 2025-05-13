<?php

namespace App\Services;

use App\Models\BlockDate;
use App\Models\Trip;
use App\Services\TripDate\DateService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class BlockDateService
{
    public function getUnBlockedDatesOnly($expandedDates, $trip)
    {
        $agency = auth()->check() ? userAgency() : agency();

//        if(in_array(\Request::route()->getName(), ["dates.store","prices.store"])){
//            $trip = Trip::where('slug', $tripSlug)->where('agency_id', userAgency('id'))->first();
//        }else{
//            $trip = Trip::where('agency_id', agency('id'))->where('slug', $tripSlug)->first();
//        }

        $tripDuration = $trip->duration_value_day;

        // Fetch global block dates for the current agency
        $globalBlockDates = BlockDate::select(['start_date', 'end_date', 'repeat_every_year'])
            ->where('agency_id', $agency->id)
            ->where('is_global', true)
            ->get();

        // Fetch trip-specific block dates for the current agency and trip
        $tripBlockDates = BlockDate::select(['start_date', 'end_date', 'repeat_every_year'])
            ->where('agency_id', $agency->id)
            ->where('trip_id', $trip->id)
            ->where('is_global', false)
            ->get();

        // Combine global and trip-specific block dates into a single collection
        $blockDates = collect($globalBlockDates)->merge($tripBlockDates);

        // Iterate over each expanded date and filter out dates that fall within the block dates
        foreach ($expandedDates as $expandedDate) {
            $currentStartDate = Carbon::parse($expandedDate['start']['start_at']);
            if($tripDuration > 1){
                $currentEndDate = $currentStartDate->copy()->addDays($tripDuration);
            }else{
                $currentEndDate = $currentStartDate;
            }
            foreach ($blockDates as $blockDate) {
                $blockStartDate = Carbon::parse($blockDate->start_date);
                $blockEndDate = Carbon::parse($blockDate->end_date);

                // Handle dates with "repeat every year" enabled
                $currentRepeatedBlockStartDate = $blockDate->repeat_every_year
                    ? $currentStartDate->format('Y') . '-' . $blockStartDate->format('m-d')
                    : null;

                $currentRepeatedBlockEndDate = $blockDate->repeat_every_year
                    ? $currentStartDate->format('Y') . '-' . $blockEndDate->format('m-d')
                    : null;
                //check if currentrepeatstartdate is higher than currentrepeatedblockstartdate
                if($currentRepeatedBlockStartDate > $currentRepeatedBlockEndDate){
                    $currentRepeatedBlockEndDate = $currentEndDate->format('Y')+1 . '-' . $blockEndDate->format('m-d');
                }

                // Check if the current start date falls within the block date range
                if ($currentStartDate->between($blockStartDate, $blockEndDate)) {
                    $expandedDates = $expandedDates->reject(function ($expandedDate) use ($blockStartDate, $blockEndDate) {
                        $dateToCheck = Carbon::parse($expandedDate['start']['start_at']);
                        return $dateToCheck->between($blockStartDate, $blockEndDate);
                    });
                    break;
                }

                // Check if the current start date falls within a repeated block date range
                if ($currentRepeatedBlockStartDate && $currentRepeatedBlockEndDate && $currentStartDate->between($currentRepeatedBlockStartDate, $currentRepeatedBlockEndDate)) {
                    $expandedDates = $expandedDates->reject(function ($expandedDate) use ($currentRepeatedBlockStartDate, $currentRepeatedBlockEndDate) {
                        $dateToCheck = Carbon::parse($expandedDate['start']['start_at']);
                        return $dateToCheck->between($currentRepeatedBlockStartDate, $currentRepeatedBlockEndDate);
                    });
                    break;
                }


                /**
                 * Checks if the block start date or block end date falls between the current start date and end date.
                 * If so, it filters out the expanded dates that fall within the block date range.
                 *
                 * @param Carbon $blockStartDate The start date of the block period.
                 * @param Carbon $blockEndDate The end date of the block period.
                 * @param Carbon $currentStartDate The current start date to check against.
                 * @param Carbon $currentEndDate The current end date to check against.
                 * @param Collection $expandedDates The collection of expanded dates to be filtered.
                 * @param int $tripDuration The duration of the trip.
                 *
                 * @return void
                 */
                if($blockStartDate->between($currentStartDate, $currentEndDate) || $blockEndDate->between($currentStartDate, $currentEndDate)){
                    $expandedDates = $expandedDates->reject(function ($expandedDate) use ($blockStartDate, $blockEndDate, $tripDuration) {
                        $startDateToCheck = Carbon::parse($expandedDate['start']['start_at']);
                        $endDateToCheck = Carbon::parse($expandedDate['end']['date']);
                        return $blockStartDate->between($startDateToCheck, $endDateToCheck) || $blockEndDate->between($startDateToCheck, $endDateToCheck);
                    });
                    break;
                }

                /**
                 * Checks if the current repeated block start and end dates fall within the current start and end dates.
                 * If they do, it filters out the expanded dates that fall within the repeated block dates.
                 *
                 * @param string $currentRepeatedBlockStartDate The start date of the current repeated block.
                 * @param string $currentRepeatedBlockEndDate The end date of the current repeated block.
                 * @param \Illuminate\Support\Collection $expandedDates The collection of expanded dates to be filtered.
                 * @param string $currentStartDate The current start date to check against.
                 * @param string $currentEndDate The current end date to check against.
                 *
                 * @return void
                 */
                if ($currentRepeatedBlockStartDate && $currentRepeatedBlockEndDate && (Carbon::parse($currentRepeatedBlockStartDate)->between($currentStartDate, $currentEndDate) ||  Carbon::parse($currentRepeatedBlockEndDate)->between($currentStartDate, $currentEndDate))) {
                    $expandedDates = $expandedDates->reject(function ($expandedDate) use ($currentRepeatedBlockStartDate, $currentRepeatedBlockEndDate) {
                        $startDateToCheck = Carbon::parse($expandedDate['start']['start_at']);
                        $endDateToCheck = Carbon::parse($expandedDate['end']['date']);
                        return Carbon::parse($currentRepeatedBlockStartDate)->between($startDateToCheck, $endDateToCheck) || Carbon::parse($currentRepeatedBlockEndDate)->between($startDateToCheck, $endDateToCheck);
                    });
                    break;
                }
            }
        }

        return $expandedDates;
    }
}
