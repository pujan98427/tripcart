<?php


namespace App\Services\Booking;

use App\CacheService\TripCacheService;
use App\Enums\InsuranceType;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\BookingDate;
use App\Models\BookingInsurance;
use App\Models\BookingTraveller;
use App\Models\Bookkeeping;
use App\Models\Coupon;
use App\Models\Currency;
use App\Models\Trip;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Services\TripDate\DateService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Builder\CheckoutFormTraveler;

class BookingService extends SetterService
{
    private static array $dateAvailableBookingCount;

    /**
     * Verify the tour total price from the client matches the server-side resource amounts.
     *
     * @param  string  $total
     * @param  string|null  $discount
     * @param  string|null  $booking_fee
     * @param  null  $appliedCoupon
     * @param   $trip
     * @return boolean
     */
    public static function verifyDetails(string $total, ?string $discount, ?string $booking_fee, $appliedCoupon = null, $trip = null, $fullPaymentDiscount = 0, $requireTravelInsurance = "no"): bool
    {
        $verification = new TotalVerificationService(static::$bookingAccounting, static::$tripDatePrice, static::$tripPrice, $appliedCoupon, $trip, $fullPaymentDiscount, $requireTravelInsurance == "yes");
        $verification->startProcess();

        [$generatedSubtotal, $generatedDiscount] = $verification->get();
        $formSubtotal = (float)$total - (float)$booking_fee;

        if (roundToDecimal($discount) !== roundToDecimal($generatedDiscount)) {
            return false;
        }

        if (roundToDecimal($formSubtotal) !== roundToDecimal($generatedSubtotal)) {
            return false;
        }

        return true;
    }

    /**
     * Stores the booking data to the database.
     *
     * @param  int|float  $total
     * @param  int|float|null  $discount
     * @param  string  $startDate
     * @param $endDate
     * @param  string|int  $tripId
     * @param $paymentType
     * @param $booking_fee
     * @param  int  $depositAmount
     * @param $dateId
     * @param $customerNote
     * @param $coupon_discount
     * @param  null  $group_size
     * @param  null  $package_name
     * @return Booking
     */

    public static function save($total, $discount, $startDate, $endDate, $tripId, $paymentType, $booking_fee, $depositAmount = 0, $dateId, $customerNote, $coupon_discount, $group_size = null, $package_name = null, $fullPaymentDiscount = 0, $travelerSize = null): Booking
    {
        $booking = Booking::create([
            'user_id'            => static::$userId,
            'agency_id'          => static::$agencyId,
            'booking_id'         => Booking::query()->where("agency_id", static::$agencyId)->max('booking_id') + 1,
            'trip_id'            => $tripId,
            'session_id'         => session()->getId(),
            'slug'               => Str::random(),
            'subtotal'           => (float)$total + (float)$discount,
            'discount'           => (float)$discount,
            'amount'             => (float)$total,
            'booking_fee'        => (float)$booking_fee,
            'paid_amount'        => 0,
            'deposit_amount'     => $depositAmount,
            'starts_at'          => $startDate,
            'ends_at'            => $endDate,
            'is_payment_settled' => 0,
            'coupon_discount'    => $coupon_discount,
            'customer_note'      => $customerNote,
            'group_size'         => $group_size,
            'package_name'       => $package_name,
            'discount_on_full_payment' => $fullPaymentDiscount,
            'traveler_size' => $travelerSize,
            'need_insurance' => request()->has('travel_insurance') && request('travel_insurance') === 'yes',
        ]);
        static::bookingDate($booking, $dateId);
        static::bookkeeping($booking);
        static::travellers($booking);
        static::insurance($booking);
        static::duePaymentReminder($booking);

        return $booking;
    }

    public static function bookingDate($booking, $dateId): void
    {
        $time = request()->has('time') && request('time') ? request('time') : null;
        BookingDate::create(['booking_id' => $booking->id, 'trip_date_id' => $dateId, 'date' => request('on'), 'time' => $time]);
    }

    public static function bookingCount($booking): void
    {
        $bookingDate = BookingDate::where('booking_id', $booking->id)->first();
        if (!$bookingDate) {
            return;
        }

        if ($bookingDate->time) {
            $startsAt = "$bookingDate->date $bookingDate->time";
        } else {
            $startsAt = "$bookingDate->date";
        }

        if (!empty($bookingDate->time)) {
            // Ensure the time includes seconds by appending ":00" if necessary
            $timeWithSeconds = preg_match('/^\d{2}:\d{2}$/', $bookingDate->time)
                ? "{$bookingDate->time}:00"
                : $bookingDate->time;
            $startsAt = Carbon::createFromFormat('Y-m-d H:i:s', "{$bookingDate->date} {$timeWithSeconds}")
                ->format('Y-m-d H:i:s');
        } else {
            $startsAt = "$bookingDate->date 00:00:00";
        }

        $bookingStatus = DB::table('trip_booking_status')->where(['trip_id' => $booking->trip_id, 'trip_date_id' => $bookingDate->trip_date_id, 'starts_at' => $startsAt])->first();

        if ($bookingStatus) {
            // Increment the booking count if a record exists
            DB::table('trip_booking_status')
                ->where([
                    'trip_id' => $booking->trip_id,
                    'trip_date_id' => $bookingDate->trip_date_id,
                ])
                ->where('starts_at', $startsAt)
                ->update([
                    'booking_count' => (int)$bookingStatus->booking_count + $booking->traveler_size??0,
                    'last_transaction' => sha1($booking->slug), // Update the last transaction hash to avoid duplicate booking count
                ]);
        } else {
            // Create a new booking status record if none exists
            DB::table('trip_booking_status')->insert([
                'trip_id' => $booking->trip_id,
                'trip_date_id' => $bookingDate->trip_date_id,
                'booking_count' => $booking->traveler_size??0,
                'starts_at' => $startsAt,
                'last_transaction' => sha1($booking->slug),
            ]);
        }
        $tourService  = new TripCacheService;
        $tourService->resetCache($booking->trip);
    }

    /**
     * Store the bookkeeping information, which includes tour price categories and extra services.
     *
     * @param Booking $booking
     * @return void
     */
    private static function bookkeeping(Booking $booking): void
    {
        foreach (static::$bookingAccounting as $accounting) {
            Bookkeeping::create([
                'booking_id'       => $booking->id,
                'accountable_id'   => $accounting['accountable_id'],
                'accountable_type' => $accounting['accountable_type'],
                'base_price'       => $accounting['base_price'],
                'quantity'         => $accounting['quantity'],
                'discount_amount'  => $accounting['accountable_type'] === 'App\Models\TripPriceCategory' ? $accounting['discount_amount'] : null, // different traveller categories may have discount but not the extra services
            ]);
        }
    }

    private static function insurance(Booking $booking): void
    {
        if (request()->has('travel_insurance') && request('travel_insurance') === 'yes') {
            $travelInsurancePlanId = request()->has('travel_insurance_plan_id') ? request('travel_insurance_plan_id') : null;
            if ($travelInsurancePlanId) {
                $trip = Trip::with('affiliateInsuranceLink')->find($booking->trip_id);
                $travelInsurancePlan = $trip->travelInsurancePlans()->where('travel_insurance_plan_id', $travelInsurancePlanId)->first();
                if (!$travelInsurancePlan) {
                    return; // If the travel insurance plan is not found, do not create
                }
                $insurancePrice = $travelInsurancePlan->pivot->price;
                $insurancePlanName = $travelInsurancePlan->title;

                BookingInsurance::create([
                    'booking_id' => $booking->id,
                    'traveler_count' => $booking->traveler_size ?? 1,
                    'insurance_type' => InsuranceType::PREDEFINED->value,
                    'travel_insurance_plan_id' => request()->has('travel_insurance_plan_id') ? request('travel_insurance_plan_id') : null,
                    'insurance_plan_name' => $insurancePlanName ?? null,
                    'insurance_price' => $insurancePrice ?? null,
                    'insurance_price_per_traveler' => request('insurance_price_per_traveler') ?? null,
                    'insurance_total' => request('insurance_total') ?? null,
                    'pricing_type' => $travelInsurancePlan->pricing_type ?? 'fixed',
                    'insurance_link' => $trip->affiliateInsuranceLink->link_url ?? null,
                ]);
            }

            if (request()->has('affiliate_link')) {
                BookingInsurance::create([
                    'booking_id' => $booking->id,
                    'traveler_count' => $booking->traveler_size ?? 1,
                    'insurance_type' => InsuranceType::AFFILIATE_LINK->value,
                    'travel_insurance_plan_id' => null,
                    'pricing_type' => request('affiliate_pricing_type') ?? 'fixed',
                    'insurance_link' => request('affiliate_link') ?? null,
                ]);
            }
        }
    }

    /**
     * Store the traveler details.
     *
     * @param Booking $booking
     * @return void
     */
    private static function travellers(Booking $booking): void
    {
        $isDynamicTraveller = request()->has('traveller-category') && request()->input('traveller-category') == sha1('dynamic-traveller');
        foreach (static::$travellers as $key => $traveller) {
            $tripPriceCategory = TripPriceCategory::select('id')->where(['label' => $traveller['category'], 'agency_id' => $booking->agency_id])->first();
            if ($isDynamicTraveller) {
                BookingTraveller::create([
                    'booking_id' => $booking->id,
                    'honorific' => $traveller['honorific'] ?? null,
                    'full_name' => $traveller['name'] ?? null,
                    'email' => $traveller['email'] ?? null,
                    'phone' => $traveller['phone'] ?? null,
                    'dob' => $traveller['dob'] ?? null,
                    'nationality' => $traveller['nationality'] ?? null,
                    'trip_price_category_id' => $tripPriceCategory->id ?? null,
                    'is_dynamic_traveller' => true,
                    'other_info' => array_merge(
                        array_filter(array_diff_key($traveller, array_flip(['honorific', 'name', 'firstName', 'lastName', 'email', 'phone', 'dob', 'nationality','status'])), function($value) {
                            return !is_null($value) && $value !== '';
                        }),
                        ['traveller_type' => $key === 0 ? 'lead_traveller' : 'additional_traveller','agency_id' => $booking->agency_id]
                    ),
                    'form_info' => self::getFormInfo($key === 0 ? 'lead_traveller' : 'additional_traveller', $booking->agency_id)
                ]);
            } else {
                BookingTraveller::create([
                    'booking_id'  => $booking->id,
                    'honorific'   => $traveller['honorific'],
                    'full_name'   => $traveller['name'],
                    'email'       => array_key_exists('email', $traveller) ? $traveller['email'] : null,
                    'phone'       => array_key_exists('phone', $traveller) ? $traveller['phone'] : null,
                    'dob'         => $traveller['dob_year'] . '-' . $traveller['dob_month'] . '-' . $traveller['dob_day'],
                    'nationality' => $traveller['nationality'],
                    'trip_price_category_id' => $tripPriceCategory->id ?? null
                ]);
            }
        }
    }

    private static function duePaymentReminder(Booking $booking): void
    {
        if (!$booking->is_payment_settled && $booking->deposit_amount > 0) {
            if ($booking->agency->accept_deposit_payment) {
                $remaining_days = $booking->starts_at->diffInDays(now());
                $due_payment_reminder = $booking->agency->due_payment_reminder;
                $isMailSendable = $remaining_days <= $due_payment_reminder && $remaining_days > 0;
                if ($isMailSendable) {
                    DB::table('email_status')->insert([
                        'mailable_id' => $booking->id,
                        'mailable_type' => 'due_payment_reminder',
                        'sent_at' => now(),
                        'email' => $booking->travellers->first()->email,
                    ]);
                }
            }
        }
    }

    public static function getFormInfo($travellerType, $agencyID)
    {
        if (!in_array($travellerType, ['lead_traveller', 'additional_traveller'])) {
            return null;
        }

        $query = CheckoutFormTraveler::where('agency_id', $agencyID);

        $form = match ($travellerType) {
            'lead_traveller' => $query->leadTraveller()->first(),
            'additional_traveller' => $query->additionalTraveller()->first(),
            default => null,
        };

        return $form?->form_fields ?? null;
    }

    public static function getCurrencyCode(Booking $booking, bool $isCodeInUpperCase)
    {
        $agency = Agency::where('id', $booking->agency_id)->first();
        $currencySymbol = $agency->currency_symbol ?? '$';
        $cacheKey = $agency->domain . '_currency_code';

        $requiredFormattedCurrencyCode = 'usd';
        $requiredFormattedCurrencyCode = self::getCodeBasedOnSymbol($currencySymbol);
        return $isCodeInUpperCase ? strtoupper($requiredFormattedCurrencyCode) : $requiredFormattedCurrencyCode;
    }

    public static function getCodeBasedOnSymbol($symbol = null)
    {
        // Getting the currency code of agency's currency
        $agency = auth()->check() ? userAgency() : agency();
        $currencyId = data_get($agency, 'currencySetting.currency_id');
        if($currencyId){
            $currency = Currency::where('id', $currencyId)->first();
            $currencyCode = $currency ? $currency->code : 'USD';
        }else{
            $currencyCode = 'USD';
        }
        return $currencyCode;
    }

    public static function getAvailableBookingCount($tripId, $tripDateId, $startAt): int
    {
        $startAt = count(explode(" ", $startAt)) == 2 ? $startAt : "$startAt 00:00:00";
        return DB::table('trip_booking_status')
            ->where([
                'trip_id' => $tripId,
                'trip_date_id' => $tripDateId,
                'starts_at' => $startAt,
            ])
            ->value('booking_count') ?? 0;
    }

    public static function getAvailablePax($trip, $tripDate, $startingDate, $getBookedCount = false, $bookedSeats = [])
    {
//        $bookingsCount = self::getAvailableBookingCount($trip->id, $tripDate->id, $startingDate);
        $startAt       = $startingDate." 00:00:00";
        $bookingsCount = isset($bookedSeats[$startAt]) && isset($bookedSeats[$startAt]['booking_count'])
            ? $bookedSeats[$startAt]['booking_count']
            : 0;

        $totalPax      = $tripDate->total_pax;

        // Setting the max pax of primary category if max pax of date is not set
        if (!isset($tripDate->total_pax)) {
            $totalPax = $trip->defaultCategoryPrice ? $trip->defaultCategoryPrice->max_pax : null;
        }

        // If total pax is 0, then availability count is 0
        if ($tripDate->total_pax == 0) {
            $availabilityCount = $tripDate->total_pax;
        } else {
            $availabilityCount = $totalPax ? (int)$totalPax - $bookingsCount : null;
        }

        if ($getBookedCount) {
            return [
                'availableSeats' => $availabilityCount,
                'bookedSeats'    => $bookingsCount,
            ];
        } else {
            return $availabilityCount;
        }
    }
}
