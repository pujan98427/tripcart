<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Builder\CheckoutFormTraveler;
use App\Models\Country;
use App\Models\Coupon;
use App\Models\CouponUseLog;
use App\Models\ExtraService;
use App\Models\Feature;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripPackage;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use App\Services\Booking\AcceptedCurrencyService;
use App\Services\Booking\BookingService;
use App\Services\Booking\OnPagePaymentService;
use App\Services\Payment\PaymentService;
use App\Services\TripDate\CheckoutDateExistsService;
use App\Services\TripDate\CheckoutDurationService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use App\Traits\AgencyHomePage;
use App\Traits\Checkout\CheckoutURI;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    use AgencyHomePage, CheckoutURI;

    public function __construct(
        private readonly UserPaymentGatewayCredentialService $credentialService,
        private readonly PaymentService                      $paymentService,
    ) {}

    public function index(Request $request)
    {
        // if (session()->has('payment-success-trip')) {
        //     $sessionTrip = session('payment-success-trip.trip');
        //     $sessionReference = session('payment-success-trip.reference');
        //     $requestTrip = request()->get('trip');
        //     $requestReference = request()->get('reference');
        //     if ($sessionTrip === $requestTrip && $sessionReference === $requestReference) {
        //         session()->forget('payment-success-trip');
        //         return redirect(route('trip.detail', $requestTrip));
        //     }
        // }
        $agency = agency();
        $currency = $agency->currency_symbol;

        if (
            !$request->query('trip')
            && !$request->query('reference')
            && !$request->query('on')
        ) {
            abort(404, 'please provide query string to get');
        }

        $defaultConsent = $this->credentialService->defaultConsent();
        $payment_gateway_id = $defaultConsent ? $defaultConsent->payment_gateway_id : 0;
        $paymentGateways = $this->credentialService->paymentGatewaysWithDefaultTop($payment_gateway_id);

        $show_authorize_button = false;
        $authorize_net_keys = null;
        //check if paymentGateways has authorize.net or razor pay
        foreach ($paymentGateways as $paymentGateway) {
            if ($paymentGateway->type == PaymentGatewayType::AUTHORIZE_NET) {
                $show_authorize_button = true;
                $authorize_net_keys = [];
                foreach ($paymentGateway->credentialFields as $credentialField) {
                    $authorize_net_keys[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                }
            }
        }

        $tripPackage = TripPackage::where('slug', $request->query('pkg'))
            ->whereHas('trip', function ($query) use ($request) {
                $query->where('slug', $request->query('trip'));
            })
            ->first();

        $trip = Trip::with(["tripExtraServices", 'prices' => function ($q) use ($tripPackage) {
            $q->where('trip_package_id', $tripPackage->id ?? null)
                ->with('groupDiscounts');
        }, 'defaultImage.image'])
            ->where('slug', $request->query('trip'))
            ->where('agency_id', $agency->id)
            ->where('is_active', 1)
            ->first();

        if (!$trip) {
            abort(404, 'Tour not found');
        }

        $extraServices = [];

        if ($trip->tripExtraServices) {
            $extraServices = ExtraService::with(['extra_service_items', 'extra_service_items.defaultImage'])
                ->where('agency_id', $agency->id)
                ->whereHas('extra_service_items', function ($query) {
                    $query->where('status', 1);
                })
                ->where('status', 1)
                ->whereIn('extra_services.id', collect($trip->tripExtraServices)->pluck('extra_service_id')->toArray())
                ->get();
            $tripExtraServicesMap = $trip->tripExtraServices->pluck('order', 'extra_service_id');
            $extraServices = $extraServices->sortBy(function ($extraService) use ($tripExtraServicesMap) {
                return $tripExtraServicesMap->get($extraService->id, PHP_INT_MAX);
            })->values();
        }
        $prefix = Config::get('database.connections.' . \config('database.default') . '.prefix');

        $date = TripDate::with(['prices' => function ($q) use($tripPackage, $prefix, $trip) {
            $q->join('trip_price_categories', 'trip_date_prices.trip_price_category_id', '=', 'trip_price_categories.id')
                ->select("trip_date_prices.*")
                ->where('trip_package_id', $tripPackage->id ?? null)
                ->orderByRaw("CASE WHEN ${prefix}trip_date_prices.trip_price_category_id = ? THEN 1 ELSE 0 END DESC", [$trip['primary_trip_price_category_id'] ?? 0])
                ->orderBy('trip_price_categories.created_at')
                ->with('groupDiscounts');
            }])
            ->where('trip_id', $trip->id)
            ->where('slug', $request->query('reference'))
            ->first();

        if (!$date || $date->prices->count() < 1) {
            abort(404, 'Tour date not found');
        }

        $counters = [];
        if ($request->has('counters')) {
            $counters = json_decode(urldecode($request->counters), true);
        } else {
            foreach ($trip->prices as $price) {
                $counters[$price->TripPriceCategory->label] = $price->min_pax;
            }
        }
        $caseStatement = !empty($counters)
            ? collect($counters)->map(function ($value, $label) {
                $normalizedLabel = str_replace(' ', '', $label);
                return "WHEN REPLACE(label, ' ', '') = '$normalizedLabel' THEN " . intval($value);
            })->implode(' ')
            : null;
        $priceCategories = TripPriceCategory::whereIn('id', $date->prices->pluck('trip_price_category_id'))
            ->where('status', 1)
            ->where('agency_id', $agency->id)
            ->with(['tripPrice' => function ($query) use ($trip) {
                $query->where('trip_id', $trip['id'])
                    ->select(['id', 'trip_price_category_id', 'min_pax', 'max_pax']);
            }])
            ->select([
                'id',
                'label',
                'age_group',
                'description',
                'localized',
                'accommodation',
                DB::raw(
                    $caseStatement
                        ? "CASE $caseStatement ELSE 0 END AS counter"
                        : "IF(is_default = 1, 1, 0) AS counter"
                ),
            ])
            ->orderByRaw("CASE WHEN id = ? THEN 1 ELSE 0 END DESC", [$trip['primary_trip_price_category_id'] ?? 0])
            ->orderBy('created_at')
            ->get();

        $params = $request->all();

        if ($request->query('group_size_title')) {
            $groupDiscount = $date->prices->first()
                ->groupDiscounts
                ->where('is_active', 1)
                ->where('group_name', $request->query('group_size_title'))
                ->first();
            if (!$groupDiscount) {
                if ($trip->prices->first()->has_group_discount) {
                    $groupDiscount = $trip->prices->first()->groupDiscounts->where('group_name', $request->query('group_size_title'))->first();
                }
                if (!$groupDiscount) {
                    abort(404, 'Invalid group size selected');
                }
            }
            $groupSize = $groupDiscount->min_person;
            $params['group_size'] = $groupSize;
        }

        $isCheckoutDateAllowed = CheckoutDateExistsService::setStartDate($date->starting_at)
            ->setFrequency($date->repeats)
            ->setEndDate(Carbon::parse($request->query('on'))->addDays(28))
            ->check($request->query('on'));

        if (!$isCheckoutDateAllowed) {
            abort(404, 'Departure date is not applicable');
        }

        $agency = agency();
        $agencyUsages = agencyUsages($agency->id);
        $hasBookingFeeFeature = data_get($agencyUsages, 'booking_fee');

        $tripDates            = CheckoutDurationService::generate($request->query('on'), $trip->duration_value_day, $trip->duration_type);
        $navigations          = agency()->navigationMenuProvider();
        $bookingFee           = ($hasBookingFeeFeature and $agency->bookingfee) ? $agency->bookingfee : null;
        $acceptDepositPayment = $agency->accept_deposit_payment;

        /**
         * Remove payment option from session
         */
        Session::forget('paymentOption');

        $tripRooms = TripRoomSetting::query()
            ->withWhereHas('globalRoomSetting', function ($query) {
                $query->where('status', 1);
            })
            ->where('trip_id', $trip->id)
            ->where('trip_room_settings.status', 1)
            ->get();
        $currencySymbol = strtoupper(BookingService::getCodeBasedOnSymbol($request->currency ?? $currency));
        $coupon_count = Coupon::where('agency_id', $agency->id)->where('status', 1)->where(function ($query) {
            $query->whereNull('end_date')->orWhere('end_date', '>', Carbon::now());
        })->count();

        $checkoutMessage = null;
        $isDepositBooking = (bool)$agency->deposit_for_late_bookings;
        if ($agency->accept_deposit_payment) {
            $duePaymentDay = Carbon::createFromFormat('d M, Y (D)', $tripDates['start'])->subDays($agency->due_payment_reminder);
            if (!$duePaymentDay->isPast()) {
                $duePaymentDate = Carbon::createFromFormat('d M, Y (D)', $tripDates['start'])->subDays($agency->due_payment_reminder)->format('F d, Y');
                $checkoutMessage = str_replace('{payment_due_date}', "<b>{$duePaymentDate}</b>", $agency->checkout_message);
                $isDepositBooking = true;
            }
        }
        // Sending the session key and later on will be used to identify if the payment is onsite or not
        $sessionKey = OnPagePaymentService::getSessionKeyForOnsitePayment($agency->id);
        if(Session::has("{$sessionKey}_refresh") && Session::get("{$sessionKey}_refresh") == true){
            Session::forget($sessionKey);
            Session::forget("{$sessionKey}_fail");
            Session::forget("{$sessionKey}_refresh");
        }
        // As its initiated at first, so if the page is refreshed, then the session will be cleared
        Session::forget("{$sessionKey}_refresh");
        Session::put("{$sessionKey}_refresh", true);

        $nationalities = Country::select('id', 'name')->get();
        $travellerFormElements = $this->checkoutTravellerFormElements();

//        Travel insurance
        $travelInsurance = agency()->travelInsurance;
        $insuranceData = [];
        $insuranceData['travel_insurance'] = $travelInsurance;
        $feature = Feature::select('id', 'is_travel_insurance_enabled')->where('agency_id', $agency->id)->first();
        $insuranceData['trip_id'] = $trip->id;
        $insuranceData['trip_days'] = $trip->duration_type === 'Day' ? $trip->duration_value_day : 1;
        $insuranceData['mandatory_insurance'] = $trip->mandatory_insurance;
        $insuranceData['insurance_type'] = $trip->insurance_type; // predefined or affiliate_link
        $insuranceData['insurance_plans'] = $trip->travelInsurancePlans;
        $insuranceData['affiliate_link'] = $trip->affiliateInsuranceLink;
        $insuranceData['show_insurance_section'] = $feature->is_travel_insurance_enabled && (collect($insuranceData['insurance_plans'])->count() || collect($insuranceData['affiliate_link'])->count());

        return view('frontend.checkout', compact('paymentGateways', 'defaultConsent', 'extraServices', 'priceCategories', 'trip', 'date',
            'tripDates', 'currency', 'navigations', 'tripRooms', 'bookingFee', 'acceptDepositPayment', 'params', 'show_authorize_button', 'authorize_net_keys',
            'checkoutMessage', 'isDepositBooking', 'coupon_count', 'sessionKey', 'currencySymbol', 'nationalities', 'travellerFormElements', 'insuranceData'));
    }

    public function checkoutTravellerFormElements()
    {
        $feature = Feature::select('custom_checkout')->filterByAgency()->first();
        $leadTraveller = null;
        $additionalTraveller = null;
        if ($feature?->custom_checkout) {
            $leadTraveller = CheckoutFormTraveler::agency()->leadTraveller()->select('status','form_fields')->first();
            $additionalTraveller = CheckoutFormTraveler::agency()->additionalTraveller()->select('status','form_fields')->first();
        }
        $customCheckoutEnabled = $feature?->custom_checkout
            && ($leadTraveller && $leadTraveller->form_fields)
            && ($additionalTraveller && $additionalTraveller->form_fields);

        return [
            'custom_checkout_enabled' => (bool)$customCheckoutEnabled,
            'lead_traveler_enabled' => $leadTraveller ? (bool)$leadTraveller->status : false,
            'additional_traveler_enabled' => $additionalTraveller ? (bool)$additionalTraveller->status : false,
            'lead_travelers' => $leadTraveller ? $leadTraveller->form_fields : null,
            'additional_travelers' => $additionalTraveller ? $additionalTraveller->form_fields : null,
        ];
    }

    public function store(StoreBookingRequest $request)
    {
        $agency = agency();
        $navigations = agency()->navigationMenuProvider();

        $request->person = array_map(function ($item) {
            $item['name'] = trim((isset($item['firstName']) ? $item['firstName'] : '') . ' ' . (isset($item['lastName']) ? $item['lastName'] : ''));
            return $item;
        }, $request->person);

        if (!$agency) {
            // TODO: create a blade file and render
            return abort(404);
        }

        $checkoutRoute = $this->checkoutURI(
            $this->useAgencyHomePage($agency),
            $request->query('trip'),
            $request->query('reference'),
            $request->query('on'),
            'self_checkout',
            $request->query('counters', null),
            $request->query('pkg', null)
        );
        $paymentType = $request->get('payment_type');
        if ($paymentType === null || $request->get('amount') === null) {
            return redirect()->to($checkoutRoute);
        }

        $trip = Trip::with(['prices' => fn($query) => $query->with('groupDiscounts')])
            ->where('slug', $request->query('trip'))
            ->where('agency_id', $agency->id)
            ->where('is_active', 1)
            ->first();

        $tripDates = CheckoutDurationService::generate($request->query('on'), $trip->duration_value_day, $trip->duration_type);

        if (!$trip) {
            return view('frontend.payment.fail', [
                'error' => 'Tour does not exist.',
                'checkout' => $checkoutRoute,
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }

        $date = TripDate::with(['prices' => fn($query) => $query->with('groupDiscounts')])
            ->where('trip_id', $trip->id)
            ->where('slug', $request->query('reference'))
            ->first();

        if (!$date || $date->prices->count() < 1) {
            return view('frontend.payment.fail', [
                'error' => 'Tour date and date price is not configured.',
                'checkout' => $checkoutRoute,
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }

        $isCheckoutDateAllowed = CheckoutDateExistsService::setStartDate($date->starting_at)
            ->setFrequency($date->repeats)
            ->setEndDate(Carbon::parse($request->query('on'))->addDays(28))
            ->check($request->query('on'));

        if (!$isCheckoutDateAllowed) {
            return view('frontend.payment.fail', [
                'error' => 'Tour departure is invalid.',
                'checkout' => $checkoutRoute,
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }
        //if query string has pkg then save package name in booking table
        $package = null;
        if ($request->query('pkg')) {
            $package = $trip->packages->where('slug', $request->query('pkg'))->first();
            $date->prices = $trip->prices->where('trip_package_id', $package->id);
            $trip->prices = $trip->prices->where('trip_package_id', $package->id);
        }

        BookingService::setUserId($agency->user_id);
        BookingService::setAgencyId($agency->id);
        BookingService::setTripDatePrice($date->prices);
        BookingService::setTripPrice($trip->prices);
        BookingService::setTraveller($request->person);
        BookingService::setCategoryAccounting($request->category)
            ->setExtraAccounting($request->extra)
            ->setRoomAccounting($request->trip_rooms, $trip->id);

        /**
         * Partial Payment Section
         * DepositAmount
         */
        $amount = $request->amount;
        $discount = $request->discount;
        $depositAmount = 0;

        if ($request->has('deposit_type') and $request->deposit_type == 'partial') {
            $depositAmount = $request->deposit_amount;
        }

        /**
         * Add record on CouponUseLog
         */
        $appliedCoupon = null;
        if ($request->applied_coupon) {
            $appliedCoupon = Coupon::where('code', $request->applied_coupon)
                ->where('agency_id', $agency->id)
                ->first();

            // If coupon is one time use, then check if it is already used by the user (traveler email)
            if (isset($appliedCoupon->one_time_use) and $appliedCoupon->one_time_use) {
                $couponUseLog = CouponUseLog::where('coupon_id', $appliedCoupon->id)
                    ->where('traveller_email', $request->person[0]['email'])->where('is_used', true)
                    ->first();
                if ($couponUseLog) {
                    return view('frontend.payment.fail', [
                        'error' => 'Coupon is already used by the user.',
                        'checkout' => $checkoutRoute,
                        'navigations' => $navigations,
                        'home' => $this->useAgencyHomePage($agency)
                    ]);
                }
            }
            $discount += $request->applied_coupon_value;
        }

        /**
         * Discount on Full Payment
         */
        $fullPaymentDiscount = 0;
        if ($request->deposit_type === 'full') {
            $fullPaymentDiscount = $request->discount_on_full_value;
            $discount += $request->discount_on_full_value;
        }

        /**
         * Verification
         */
        if (!BookingService::verifyDetails($amount, $discount, $request->booking_fee, $appliedCoupon, $trip, $fullPaymentDiscount, $request["travel_insurance"] ?? "no")) {
            return view('frontend.payment.fail', [
                'error' => 'Verification of the tour price failed or is altered while requesting.',
                'checkout' => $checkoutRoute,
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }

        // Validate that the requested currency code is accepted by the payment gateway
        $currencyCode = strtolower(BookingService::getCodeBasedOnSymbol());

        $checkCurrencyValidation = AcceptedCurrencyService::isCurrencyAccepted($currencyCode, $paymentType);
        if (!$checkCurrencyValidation) {
            return view('frontend.payment.fail', [
                'error' => 'Currency is not accepted by the payment gateway.',
                'checkout' => $checkoutRoute,
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }

        $booking = BookingService::save(
            $amount,
            $discount,
            $request->query('on'),
            Carbon::createFromFormat(
                'd M, Y (D)',
                $tripDates["end"]
            )->format('Y-m-d'),
            $trip->id,
            $request->payment_type,
            $request->booking_fee,
            $depositAmount,
            $date->id,
            $request->customerNote ?? null,
            $request->applied_coupon_value ?? null,
            $request->query('group_size_title') ?? null,
            $package->name ?? null,
            $fullPaymentDiscount,
            $request->travelerSize ?? null
        );

        if ($appliedCoupon) {
            CouponUseLog::create([
                'coupon_id' => $appliedCoupon->id,
                'discount_amount' => $discount,
                'booking_id' => $booking->id,
                'traveller_email' => $request->person[0]['email'],
            ]);
        }

        $onSitePayments = ['razor_pay'];
        if (in_array($paymentType, $onSitePayments)) {
            $payment = OnPagePaymentService::createPayment(
                PaymentStatusType::PENDING,
                $booking,
                $paymentType
            );

            $sessionKey = OnPagePaymentService::getSessionKeyForOnsitePayment($agency->id);

            $paymentScript = OnPagePaymentService::getInitiatingPaymentPayload(
                strtoupper($currencyCode),
                $trip,
                $booking,
                $payment,
                $paymentType
            );

            if ($sessionKey && $paymentScript) {
                // Clear any previous session data
                Session::forget($sessionKey);
                Session::forget("{$sessionKey}_fail");
                Session::forget("{$sessionKey}_refresh");

                // Set new session data with expiry
                Session::put($sessionKey, [
                    'booking' => $booking,
                    'payment_type' => $paymentType,
                    'script' => $paymentScript,
                ], now()->addMinutes(5));

                Session::put("{$sessionKey}_fail", [
                    'message' => '',
                    'payment' => $payment,
                    'checkout' => $checkoutRoute,
                    'navigations' => $navigations,
                    'home' => $this->useAgencyHomePage($agency),
                ], now()->addMinutes(5));

                // To check if the page is refreshed or left in between while payment
                Session::put("{$sessionKey}_refresh", false);

                return redirect()->to($checkoutRoute);
            }
            // show error message if session value is not created
            return view('frontend.payment.fail', [
                'error' => '',
                'checkout' => $checkoutRoute,
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }
        return redirect()->away($this->paymentService->processPayment($booking, $paymentType));
    }

    // For onsite payments
    public function processOnSitePayment(Request $request)
    {
        $sessionKey = $request['session_key'];
        $failSessionKey = "{$sessionKey}_fail";
        $cancelData = Session::get($failSessionKey);
        if(!$request->has('onsite_payment_id')){
            // User cancelled or payment failed
            Session::forget($sessionKey);
            Session::forget("{$sessionKey}_refresh");
            Session::forget($failSessionKey);
            return view('frontend.payment.cancel', $cancelData);
        }
        $sessionData = Session::get($sessionKey);
        Session::forget($sessionKey);
        Session::forget("{$sessionKey}_refresh");
        Session::forget($failSessionKey);
        $paymentType = $sessionData['payment_type'] ?? null;
        $booking = $sessionData['booking'] ?? null;
        if (!$paymentType || !$booking) {
            return view('frontend.payment.cancel', $cancelData);
        }
        Session::put("{$paymentType}_{$booking->id}", $request['onsite_payment_id']);
        return redirect()->away($this->paymentService->processPayment($booking, $paymentType));
    }
}
