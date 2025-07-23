<?php

namespace App\Services\TripDate;

use App\Enums\DateRepeatInEnum;
use App\Models\Agency;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripDatePrice;
use App\Models\TripPriceCategory;
use App\Services\Booking\BookingService;
use App\Services\RRule\Recurrence;
use App\Traits\AgencyHomePage;
use App\Traits\Checkout\CheckoutURI;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class NextDepartureRepeatDateService
{
    use AgencyHomePage, CheckoutURI;

    public static array $daysInWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public static int $duration = 0;

    public static string $durationType = 'day';

    public static int $defaultPriceCategoryId = 0;

    public static array $datePrice = [];

    public static string $tripSlug = '';

    public static ?Agency $agency = null;

    /**
     * Provide array containing data used for trip booking.
     *
     * @param Carbon|string $startingDate
     * @param TripDate $tripDate
     * @return array
     */
    public static function straightDate(Carbon|string $startingDate, TripDate $tripDate, $trip, $bookedSeats = []): array
    {
        if (!$startingDate instanceof Carbon) {
            $startingDate = Carbon::parse($startingDate);
        }


        // Get available pax and seats booked count for the date
        $bookingData       = BookingService::getAvailablePax($trip, $tripDate, $startingDate->format('Y-m-d'), true, $bookedSeats);

        return [
            'start' => [
                'day' => static::$daysInWeek[$startingDate->format('w')],
                'date' => $startingDate->format('d M Y'),
                'start_at' => $startingDate->format('Y-m-d H:i:s'),
                'arrange' => $startingDate->format('d M')
            ],
            'date'=>$startingDate,
            'end' => static::endDateGenerator(clone $startingDate),
            'price' => static::$datePrice,
            'available' => $bookingData['availableSeats'],
            'seatsBooked'       => $bookingData['bookedSeats'],
            'booking' => static::checkoutURIUsingStatic(
                static::useStaticAgencyHomePage(static::$agency),
                static::$tripSlug,
                $tripDate->slug,
                $startingDate->format('Y-m-d')
            ),
        ];
    }

    /**
     * Generate repeated date from the starting date.
     *
     * @param TripDate $date
     * @return array
     */
    public static function repeatedDate(TripDate $date, $trip, bool $hasGroupDiscount = false): array
    {
        $decodedRepeat = json_decode($date->repeats);

        $in = property_exists($decodedRepeat, 'in') ? $decodedRepeat->in : null;
        $when = property_exists($decodedRepeat, 'when') ? $decodedRepeat->when : [];

        if (!$in) {
            return [];
        }

        if (!in_array($in, DateRepeatInEnum::toArray())) {
            return [];
        }

        if (in_array($in, DateRepeatInEnum::whenSpecificRequired()) && count($when) < 1) {
            return [];
        }

        $recurrence = new Recurrence();
        $recurrence->setStartDate($date->starting_at);
        $recurrence->setFrequency($in);
        $recurrence->setCutoffTime($date->cutoff_time);
        $recurrence->setCutoffType($date->cutoff_type);
        $recurrence->setFrequencyFrom($when);

        if (!$date->repeat_ends_at) {
            $recurrence->setEndTo(now()->addMonths(config('travel-saas-agent.trip_date_allowed_months')));
        } else {
            $recurrence->setEndTo(Carbon::parse($date->repeat_ends_at));
        }

        $repeatingDates = $recurrence->getOccurrences();

        $producedDates = [];

        
        $bookedSeats = DB::table('trip_booking_status')
            ->where('trip_date_id', $date->id)
            ->get(['booking_count', 'starts_at'])
            ->keyBy('starts_at')
            ->map(function ($item) {
                return [
                    'booking_count' => $item->booking_count,
                ];
            })
            ->toArray();


        foreach ($repeatingDates as $da) {
            $producedDates[] = static::straightDate($da, $date, $trip, $bookedSeats);
        }

        return $producedDates;
    }

    /**
     * Generate end date from the start date, add tour duration.
     *
     * @param Carbon|string $startDate
     * @return array
     */
    public static function endDateGenerator(Carbon|string $startDate): array
    {
        if (!$startDate instanceof Carbon) {
            $startDate = Carbon::parse($startDate);
        }

        if ('hour' === static::$durationType) {
            $endDate = $startDate->addHours(static::$duration - 1);

            return [
                'day' => static::$daysInWeek[$endDate->format('w')],
                'date' => $endDate->format('d M Y')
            ];
        }

        $endDate = $startDate->addDays(static::$duration - 1);

        return [
            'day' => static::$daysInWeek[$endDate->format('w')],
            'date' => $endDate->format('d M Y')
        ];
    }

    /**
     * Provide array containing price according to the dates.
     *
     * @param  TripDate  $tripDate
     * @return static
     */
    public static function provisionDatePrice(TripDate $tripDate): static
    {
        $sellingPrice = (int)$tripDate->defaultCategoryPrice?->selling_price ?? 0;
        $crossedPrice = (int)$tripDate->defaultCategoryPrice?->crossed_price ?? 0;

        static::$datePrice = [
            'selling' => $sellingPrice,
            'crossed' => $crossedPrice,
        ];

        return new static;
    }
}
