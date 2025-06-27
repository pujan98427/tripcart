<?php

namespace App\Services\TripDate;

use App\Enums\DateRepeatInEnum;
use App\Enums\GroupDiscountType;
use App\Enums\TripPackageType;
use App\Models\Agency;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripDatePrice;
use App\Models\TripPrice;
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
     * @param  Carbon|string  $startingDate
     * @param  TripDate  $tripDate
     * @param  Collection  $tripDates
     * @param  bool|null  $hasGroupDiscount
     * @return array
     */
    public static function straightDate(
        Carbon|string $startingDate,
        TripDate $tripDate,
        Collection $tripDates,
        ?bool $hasGroupDiscount,
        $bookedSeats
    ): array {
        if (!$startingDate instanceof Carbon) {
            $startingDate = Carbon::parse($startingDate);
        }

        // dd($tripDate);
        // \Log::info($tripDate);

        // Get available and booked pax for the date
        $bookingData       = BookingService::getAvailablePax($tripDate->trip, $tripDate, $startingDate->format('Y-m-d'), true, $bookedSeats);
        $availabilityCount = $bookingData['availableSeats'];
        $bookingsCount     = $bookingData['bookedSeats'];


        $timeSlotStatus = [];
        if ($tripDate->trip->type == "single day" && $tripDate->timeSlot && $tripDate->timeSlot->is_hours_enabled) {
            $timeSlots = array_filter($tripDate->timeSlot->time_slots ?? [], function ($value) {
                return $value !== '' && $value !== null;
            });

            $dateYMD            = $startingDate->format('Y-m-d');
            $monthName          = strtolower($startingDate->format('M'));
            $dayName            = strtolower($startingDate->format('D'));
            $tripRepeat         = json_decode($tripDate->repeats);
            $isTimeSlotsEnabled = false;
            switch (strtolower(trim($tripRepeat->in))) {
                case "daily":
                    $isTimeSlotsEnabled = true;
                    break;
                case "weekly":
                    if ($tripRepeat->when && in_array($dayName, $tripRepeat->when)) {
                        $isTimeSlotsEnabled = true;
                    }
                    break;
                case "monthly":
                    if ($tripRepeat->when && in_array($monthName, $tripRepeat->when)) {
                        $isTimeSlotsEnabled = true;
                    }
                    break;
                case "yearly":
                    $year           = (int) $startingDate->format('Y');
                    $startingYear   = (int) $tripDate->starting_at->format('Y');
                    $repeatEndsYear = $tripDate->repeat_ends_at ? (int) $tripDate->repeat_ends_at->format('Y') : null;
                    if ($year >= $startingYear) {
                        if ($tripDate->repeat_enabled) {
                            if ($repeatEndsYear && $repeatEndsYear >= $year) {
                                $isTimeSlotsEnabled = true;
                            }
                        } else {
                            $isTimeSlotsEnabled = true;
                        }
                    }
                    break;
                default:
                    $isTimeSlotsEnabled = false;
                    break;
            }
            if ($isTimeSlotsEnabled) {
                foreach ($timeSlots as $key => $slot) {
                    // check if slot is string or not
                    if (!is_string($slot)) {
                        continue;
                    }
                    $startsAt      = "$dateYMD $slot:00";
                    $bookingStatus = DB::table('trip_booking_status')->where([
                        'trip_id' => $tripDate->trip->id, 'trip_date_id' => $tripDate->id, 'starts_at' => $startsAt
                    ])->first();
//                    $tripDates     = collect($trip->dates);

                    $firstDate = $tripDates->first(function ($item) use ($dateYMD) {
                        $startingAt   = \Carbon\Carbon::parse($item['starting_at'])->format('Y-m-d');
                        $repeatEndsAt = isset($item['repeat_ends_at']) ? \Carbon\Carbon::parse($item['repeat_ends_at'])->format('Y-m-d') : null;
                        return $startingAt <= $dateYMD && ($repeatEndsAt === null || $repeatEndsAt >= $dateYMD);
                    });
                    $totalPax  = '';
                    if ($firstDate) {
                        $totalPax = $firstDate->total_pax ?? '';
                    } else {
                        if ($tripDate->trip->defaultCategoryPrice) {
                            $totalPax = $trip->defaultCategoryPrice->max_pax ?? '';
                        }
                    }
                    $status = 'Available';
                    if ($totalPax) {
                        $bookedPax = 0;
                        if ($bookingStatus) {
                            $bookedPax = $bookingStatus->booking_count ?? 0;
                        }
                        $status = ((int) $totalPax - (int) $bookedPax) > 0 ? 'Available' : 'Sold Out';
                    }
                    $timeSlotStatus[] = [
                        'time'   => $slot,
                        'status' => $status
                    ];
                }
            }
        }


        if ($tripDate->trip->package_type == TripPackageType::MULTIPLE->value) {
            $priceCategories = $tripDate->prices->reduce(function ($carry, $price) {
                if($price->tripPackage){
                    $packageSlug = $price->tripPackage->slug;
                    $label = str_replace(' ', '', $price->priceCategory->label);
                    if (!isset($carry[$packageSlug])) {
                        $carry[$packageSlug] = [];
                    }
                    $carry[$packageSlug][$label] = [
                        "selling_price" => $price->selling_price,
                        "crossed_price" => $price->crossed_price,
                    ];
                }
                return $carry;
            }, []);
        }else{
            $priceCategories = $tripDate->prices->reduce(function ($carry, $price) {
                $label = str_replace(' ', '', $price->priceCategory->label);
                $carry[$label] = [
                    "selling_price" => $price->selling_price,
                    "crossed_price" => $price->crossed_price,
                ];
                return $carry;
            }, []);
        }

        return [
            'start'             => [
                'day'      => static::$daysInWeek[$startingDate->format('w')],
                'date'     => $startingDate->format('d M Y'),
                'start_at' => $startingDate->format('Y-m-d H:i:s'),
                'arrange'  => $startingDate->format('M Y')
            ],
            'end'               => static::endDateGenerator(clone $startingDate),
            'price'             => static::$datePrice,
            'datePriceDiscount' => static::$dateGroupDiscounts,
            'available'         => $availabilityCount,
            'seatsBooked'       => $bookingsCount,
            'booking'           => static::checkoutURIUsingStatic(
                static::useStaticAgencyHomePage(static::$agency),
                static::$tripSlug,
                $tripDate->slug,
                $startingDate->format('Y-m-d')
            ),
            'hasGroupDiscount' => $hasGroupDiscount,
            'timeSlots' => $timeSlotStatus,
            'priceCategories' => $priceCategories,
            // 'timeSlotStatus' => $timeSlotStatus,
        ];
    }

    /**
     * Generate repeated date from the starting date.
     *
     * @param  TripDate  $date
     * @return array
     */
    public static function repeatedDate(TripDate $date, $dates, bool $hasGroupDiscount = false): array
    {
        // \Log::info($date->id);
        $decodedRepeat = json_decode($date->repeats);

        $in   = property_exists($decodedRepeat, 'in') ? $decodedRepeat->in : null;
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
            $producedDates[] = static::straightDate($da, $date, $dates, $hasGroupDiscount, $bookedSeats);
        }

        return $producedDates;
    }

    /**
     * Generate end date from the start date, add tour duration.
     *
     * @param  Carbon|string  $startDate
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
                'day'  => static::$daysInWeek[$endDate->format('w')],
                'date' => $endDate->format('d M Y')
            ];
        }

        $endDate = $startDate->addDays(static::$duration - 1);

        return [
            'day'  => static::$daysInWeek[$endDate->format('w')],
            'date' => $endDate->format('d M Y')
        ];
    }

    /**
     * Provide array containing price according to the dates.
     *
     * @param  Trip  $trip
     * @param  TripDate  $tripDate
     * @return static
     */
    public static function provisionDatePrice(Trip $trip, TripDate $tripDate): static
    {
        // Added the date group discounts in a single variable
        if ($trip->package_type == TripPackageType::SINGLE->value){
            $groupDiscounts = $tripDate->prices->mapToGroups(function ($price) {
                $categoryLabel = $price->priceCategory->label;
                $groupDiscountData = [];

                foreach ($price->groupDiscounts as $discount) {
                    if ($discount->is_active) {
                        $groupDiscountData[] = [
                            'id'         => $discount->discountable_id,
                            'min_person' => $discount->min_person,
                            'max_person' => $discount->max_person,
                            'price'      => $discount->price,
                            'group_name' => $discount->group_name,
                        ];
                    }
                }

                return [$categoryLabel => $groupDiscountData];
            })->map(function ($discounts) {
                return collect($discounts)->flatten(1)->toArray();
            })->toArray();
        } else {
            // Group discounts by package slug and price category for multiple packages
            $groupDiscounts = $tripDate->prices
                ->filter(function ($price) {
                    return $price->tripPackage !== null;
                })
                ->groupBy(function ($price) {
                    return $price->tripPackage->slug;
                })
                ->map(function ($packagePrices) {
                    return $packagePrices->mapToGroups(function ($price) {
                        $categoryLabel = $price->priceCategory->label;
                        $discountData = collect($price->groupDiscounts)
                            ->filter(function ($discount) {
                                return $discount->is_active;
                            })
                            ->map(function ($discount) {
                                return [
                                    'id'         => $discount->discountable_id,
                                    'min_person' => $discount->min_person,
                                    'max_person' => $discount->max_person,
                                    'price'      => $discount->price,
                                    'group_name' => $discount->group_name,
                                ];
                            })
                            ->toArray();

                        return [$categoryLabel => $discountData];
                    })->map(function ($discounts) {
                        return collect($discounts)->flatten(1)->toArray();
                    })->toArray();
                })
                ->toArray();
        }

        static::$dateGroupDiscounts = $groupDiscounts;
        $sellingPrice               = (int) $tripDate->defaultCategoryPrice->selling_price;
        $crossedPrice               = (int) $tripDate->defaultCategoryPrice->crossed_price;
//        assign group discount type and group size details for group size discount
        [$group_discount_type, $group_size_details] = static::getGroupSizeDetails($tripDate->defaultCategoryPrice, DateService::$tripDefaultPrice, $crossedPrice);
        if ($tripDate->trip->package_type == TripPackageType::SINGLE->value) {
            static::$datePrice = [
                'selling'             => $sellingPrice,
                'crossed'             => $crossedPrice,
                'discount'            => $crossedPrice > $sellingPrice ? $crossedPrice - $sellingPrice : null,
                'discount_percentage' => $crossedPrice !== 0 ? roundOff((($crossedPrice - $sellingPrice) / $crossedPrice) * 100) : null,
                'group_discount_type' => $group_discount_type ?? $tripDate->defaultCategoryPrice->group_discount_type,
                'group_size_details'  => $group_size_details,
            ];
        }else{
//            map with package id filter by default price category id
            static::$datePrice = $tripDate->prices->where('trip_price_category_id', static::$defaultPriceCategoryId)->mapWithKeys(function ($price) {
                $packageSellingPrice = (int) $price->selling_price;
                $packageCrossedPrice = (int) $price->crossed_price;
                return $price->tripPackage?[
                    $price->tripPackage->slug => [
                        'selling'             => $packageSellingPrice,
                        'crossed'             => $packageCrossedPrice,
                        'discount'            => $packageCrossedPrice > $packageSellingPrice ? $packageCrossedPrice - $packageSellingPrice : null,
                        'discount_percentage' => $packageCrossedPrice !== 0 ? roundOff((($packageCrossedPrice - $packageSellingPrice) / $packageCrossedPrice) * 100) : null,
                        'group_discount_type' => GroupDiscountType::GROUP_RANGE_DISCOUNT->value,//group discount type will be group range discount for multiple packages
                        'group_size_details'  => [], //group size details will be empty for multiple packages
                    ]
                ]:[];
            })->toArray();
        }


        return new static;
    }

    private static function getGroupSizeDetails($tripDateDefaultPrice, $tripDefaultPrice, $crossedPrice)
    {
        if ($tripDateDefaultPrice->group_discount_type === GroupDiscountType::GROUP_SIZE_DISCOUNT->value ||
            ($tripDefaultPrice && $tripDefaultPrice->group_discount_type === GroupDiscountType::GROUP_SIZE_DISCOUNT->value && $tripDefaultPrice->selling_price == $tripDateDefaultPrice->selling_price)) {
//            if selling price is not changed
            if ($tripDateDefaultPrice->selling_price == $tripDefaultPrice->selling_price) {
                return [
                    $tripDefaultPrice->group_discount_type,
                    self::getGroupDiscountDetails($tripDefaultPrice, $crossedPrice)
                ];
            }  else{
                return [
                    $tripDateDefaultPrice->group_discount_type,
                    self::getGroupDiscountDetails($tripDateDefaultPrice, $crossedPrice)
                ];
            }
        }
    }

    /**
     * @param $defaultPrice
     * @param $crossedPrice
     * @return mixed
     */
    private static function getGroupDiscountDetails($defaultPrice, $crossedPrice): mixed
    {
        return $defaultPrice
            ->groupDiscounts
            ->where("is_active")
            ->mapWithKeys(function ($discount) use ($crossedPrice, $defaultPrice) {
                return [
                    $discount['group_name'] => [
                        'price'               => $discount['price'],
                        'discount_percentage' => $crossedPrice !== 0 ? roundOff((($crossedPrice - $discount['price']) / $crossedPrice) * 100) : null,
                    ]
                ];
            })->toArray();
    }
}
