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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RepeatDateService
{
    use AgencyHomePage, CheckoutURI;

    public static array $daysInWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public static int $duration = 0;

    public static string $durationType = 'day';

    public static int $defaultPriceCategoryId = 0;

    public static array $datePrice = [];

    public static array $dateGroupDiscounts = [];

    public static string $tripSlug = '';

    public static ?Agency $agency = null;

    /**
     * Provide array containing data used for trip booking.
     *
     * @param Carbon|string $startingDate
     * @param string $dateSlug
     * @param integer|null $availability
     * @return array
     */
    public static function straightDate(Carbon|string $startingDate, string $dateSlug, ?int $availability, ?bool $hasGroupDiscount): array
    {
        if (!$startingDate instanceof Carbon) {
            $startingDate = Carbon::parse($startingDate);
        }

        $tripDate = TripDate::with('timeSlot')->where('slug', $dateSlug)->first();
        $trip = Trip::where('id', $tripDate->trip_id)->first();
        $bookingsCount = BookingService::getAvailableBookingCount($trip->id, $tripDate->id, $startingDate->format('Y-m-d'));
        $availabilityCount = $tripDate->total_pax ? (int)$tripDate->total_pax - $bookingsCount : null;
        $timeSlots = [];

        if($trip->type == "single day" && $tripDate->timeSlot && $tripDate->timeSlot->is_hours_enabled) {
            // Assuming time_slots is an array
            $slots = $tripDate->timeSlot->time_slots;

            // Filter time slots where is_enabled is true and nested 'slots' have valid values
            $timeSlots = array_filter($slots, function($slot) {
                // Remove null and empty string elements from the nested 'slots' array
                $isSlotsAvailable = array_filter($slot['slots'], function($value) {
                    return !is_null($value) && $value !== "";
                });

                // Return only if 'is_enabled' is true and there are valid slots
                return $slot['is_enabled'] == true && !empty($isSlotsAvailable);
            });
        }
        return [
            'start' => [
                'day' => static::$daysInWeek[$startingDate->format('w')],
                'date' => $startingDate->format('d M Y'),
                'start_at' => $startingDate->format('Y-m-d H:i:s'),
                'arrange' => $startingDate->format('M Y')
            ],
            'end' => static::endDateGenerator(clone $startingDate),
            'price' => static::$datePrice,
            'datePriceDiscount' => static::$dateGroupDiscounts,
            'available' => $availabilityCount,
            'booking' => static::checkoutURIUsingStatic(
                static::useStaticAgencyHomePage(static::$agency),
                static::$tripSlug,
                $dateSlug,
                $startingDate->format('Y-m-d')
            ),
            'hasGroupDiscount' => $hasGroupDiscount,
            'timeSlots' => $timeSlots
        ];
    }

    /**
     * Generate repeated date from the starting date.
     *
     * @param TripDate $date
     * @return array
     */
    public static function repeatedDate(TripDate $date, bool $hasGroupDiscount = false): array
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

        foreach ($repeatingDates as $da) {
            $producedDates[] = static::straightDate($da, $date->slug, $date->total_pax, $hasGroupDiscount);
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
     * @param integer $id
     * @return static
     */
    public static function provisionDatePrice(int $id): static
    {
        $tripPrice = TripDatePrice::where('trip_date_id', $id)
            ->where('trip_price_category_id', static::$defaultPriceCategoryId)
            ->first();

        // Getting the trip date with prices and group discounts
        $tripDate = TripDate::where('id',$tripPrice->trip_date_id)->with(['prices' => fn ($query) => $query->with('groupDiscounts')])->first();

        // Added the date group discounts in a single variable
        $groupDiscounts = $tripDate->prices->flatMap(function ($price) {
            $groupDiscountData = [];
            if ($price->trip_price_category_id == static::$defaultPriceCategoryId) {
                foreach($price->groupDiscounts as $discount){
                    $tempData = [
                        'id' => $discount->discountable_id,
                        'min_person' => $discount->min_person,
                        'max_person' => $discount->max_person,
                        'price' => $discount->price,
                    ];
                    $groupDiscountData[] = $tempData;
                }
            }
            return $groupDiscountData;
        })->toArray();

        // now implement where its, needed
        static::$dateGroupDiscounts = $groupDiscounts;
        $sellingPrice = (int)$tripPrice->selling_price;
        $crossedPrice = (int)$tripPrice->crossed_price;

        static::$datePrice = [
            'selling' => $sellingPrice,
            'crossed' => $crossedPrice,
            'discount' => $crossedPrice > $sellingPrice ? $crossedPrice - $sellingPrice : null,
            'discount_percentage' => $crossedPrice !== 0 ? ceil((($crossedPrice - $sellingPrice) / $crossedPrice) * 100) : null,
        ];

        return new static;
    }
}
