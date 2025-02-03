<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PaymentGatewayType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Coupon;
use App\Models\CouponUseLog;
use App\Models\ExtraService;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use App\Services\Booking\BookingService;
use App\Services\Payment\PaymentService;
use App\Services\TripDate\CheckoutDateExistsService;
use App\Services\TripDate\CheckoutDurationService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use App\Traits\AgencyHomePage;
use App\Traits\Checkout\CheckoutURI;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
        if (session()->has('payment-success-trip')) {
            $sessionTrip = session('payment-success-trip.trip');
            $sessionReference = session('payment-success-trip.reference');
            $requestTrip = request()->get('trip');
            $requestReference = request()->get('reference');
            if ($sessionTrip === $requestTrip && $sessionReference === $requestReference) {
                session()->forget('payment-success-trip');
                return redirect(route('trip.detail', $requestTrip));
            }
        }

        $agency = agency();
        $currency = $agency->currency;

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
        //check if paymentGateways has authorize.net
        foreach ($paymentGateways as $paymentGateway) {
            if ($paymentGateway->type == PaymentGatewayType::AUTHORIZE_NET) {
                $show_authorize_button = true;
                $authorize_net_keys = [];
                foreach ($paymentGateway->credentialFields as $credentialField) {
                    $authorize_net_keys[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                }
                break;
            }
        }
        $trip = Trip::with(["tripExtraServices", 'prices' => fn($query) => $query->with('groupDiscounts'), 'defaultImage.image'])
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
            $extraServices = $extraServices->sort(function ($extraService) use ($tripExtraServicesMap) {
                return $tripExtraServicesMap->get($extraService->id, PHP_INT_MAX);
            })->values();
        }

        $date = TripDate::with(['prices' => fn($query) => $query->with('groupDiscounts')])
            ->where('trip_id', $trip->id)
            ->where('slug', $request->query('reference'))
            ->first();

        if (!$date || $date->prices->count() < 1) {
            abort(404, 'Tour date not found');
        }
        
        $counters = [];
        if ($request->has('counters')) {
            $counters = json_decode(urldecode($request->counters), true);
        }

        $caseStatement = !empty($counters)
            ? collect($counters)->map(function ($value, $label) {
                $normalizedLabel = str_replace(' ', '', $label);
                return "WHEN REPLACE(label, ' ', '') = '$normalizedLabel' THEN " . intval($value);
            })->implode(' ')
            : null;

        $priceCategories = TripPriceCategory::whereIn('id', $date->prices->pluck('trip_price_category_id'))
            ->where('status', 1)
            ->where('agency_id', agency()->id)
            ->orderByDesc('is_default')
            ->select([
                'id',
                'label',
                'age_group',
                'description',
                'localized',
                DB::raw(
                    $caseStatement
                        ? "CASE $caseStatement ELSE 0 END AS counter"
                        : "IF(is_default = 1, 1, 0) AS counter"
                ),
            ])
            ->get();



        $params = $request->all();

        if ($request->query('group_size_title')) {
            $groupDiscount = $date->prices->first()->groupDiscounts->where('group_name', $request->query('group_size_title'))->first();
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
        BookingService::getCodeBasedOnSymbol($request->currency);

        return view('frontend.checkout', compact('paymentGateways', 'defaultConsent', 'extraServices', 'priceCategories', 'trip', 'date', 'tripDates', 'currency', 'navigations', 'tripRooms', 'bookingFee', 'acceptDepositPayment', 'params', 'show_authorize_button', 'authorize_net_keys'));
    }

    public function store(StoreBookingRequest $request)
    {
        $agency = agency();
        $navigations = agency()->navigationMenuProvider();

        $request->person = array_map(function ($item) {
            $item['name'] = $item['firstName'] . ' ' . $item['lastName'];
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
            'self_checkout'
        );

        if ($request->get('payment_type') === null || $request->get('amount') === null) {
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
        }
        /**
         * Verification
         */
        if (!BookingService::verifyDetails($amount, $discount, $request->booking_fee, $appliedCoupon)) {
            return view('frontend.payment.fail', [
                'error' => 'Verification of the tour price failed or is altered while requesting.',
                'checkout' => $checkoutRoute,
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }

        // Validate that the requested currency code is accepted by the payment gateway
        $currencyCode = BookingService::getCodeBasedOnSymbol($agency->currency);

        $checkCurrencyValidation = $this->isCurrencyAccepted(strtolower($currencyCode), $request->get('payment_type'));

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
        );

        if ($appliedCoupon) {
            CouponUseLog::create([
                'coupon_id' => $appliedCoupon->id,
                'discount_amount' => $discount,
                'booking_id' => $booking->id,
                'traveller_email' => $request->person[0]['email'],
            ]);
        }

        return redirect()->away($this->paymentService->processPayment($booking, $request->get('payment_type')));
    }

    /*
    * Check if the currency is accepted by the payment gateway
    */
    private function isCurrencyAccepted($currencyCode, $paymentType)
    {
        if ($paymentType === 'stripe') {
            $stripeAcceptingPaymentCodes = ['usd', 'aed', 'afn', 'all', 'amd', 'ang', 'aoa', 'ars', 'aud', 'awg', 'azn', 'bam', 'bbd', 'bdt', 'bgn', 'bhd', 'bif', 'bmd', 'bnd', 'bob', 'brl', 'bsd', 'bwp', 'byn', 'bzd', 'cad', 'cdf', 'chf', 'clp', 'cny', 'cop', 'crc', 'cve', 'czk', 'djf', 'dkk', 'dop', 'dzd', 'egp', 'etb', 'eur', 'fjd', 'fkp', 'gbp', 'gel', 'gip', 'gmd', 'gnf', 'gtq', 'gyd', 'hkd', 'hnl', 'hrk', 'htg', 'huf', 'idr', 'ils', 'inr', 'isk', 'jmd', 'jod', 'jpy', 'kes', 'kgs', 'khr', 'kmf', 'krw', 'kwd', 'kyd', 'kzt', 'lak', 'lbp', 'lkr', 'lrd', 'lsl', 'mad', 'mdl', 'mga', 'mkd', 'mmk', 'mnt', 'mop', 'mur', 'mvr', 'mwk', 'mxn', 'myr', 'mzn', 'nad', 'ngn', 'nio', 'nok', 'npr', 'nzd', 'omr', 'pab', 'pen', 'pgk', 'php', 'pkr', 'pln', 'pyg', 'qar', 'ron', 'rsd', 'rub', 'rwf', 'sar', 'sbd', 'scr', 'sek', 'sgd', 'shp', 'sle', 'sos', 'srd', 'std', 'szl', 'thb', 'tjs', 'tnd', 'top', 'try', 'ttd', 'twd', 'tzs', 'uah', 'ugx', 'uyu', 'uzs', 'vnd', 'vuv', 'wst', 'xaf', 'xcd', 'xof', 'xpf', 'yer', 'zar', 'zmw', 'usdc', 'btn', 'ghs', 'eek', 'lvl', 'svc', 'vef', 'ltl', 'sll', 'mro'];
            return in_array($currencyCode, $stripeAcceptingPaymentCodes);
        } elseif ($paymentType === 'paypal') {
            $paypalAcceptingPaymentCodes = [
                'aud',
                'brl',
                'cad',
                'cny',
                'czk',
                'dkk',
                'eur',
                'hkd',
                'huf',
                'ils',
                'jpy',
                'myr',
                'mxn',
                'twd',
                'nzd',
                'nok',
                'php',
                'pln',
                'gbp',
                'sgd',
                'sek',
                'chf',
                'thb',
                'usd'
            ];
            return in_array($currencyCode, $paypalAcceptingPaymentCodes);
        } else if ($paymentType === 'cybersource') {
            $cyberSourceAcceptingPaymentCodes = [
                "ars",
                "aud",
                "cad",
                "clp",
                "cny",
                "cop",
                "eur",
                "hkd",
                "inr",
                "eur",
                "kwd",
                "myr",
                "mxn",
                "nzd",
                "pen",
                "eur",
                "qar",
                "sar",
                "sgd",
                "zar",
                "eur",
                "uah",
                "aed",
                "gbp",
                "usd"
            ];

            return in_array($currencyCode, $cyberSourceAcceptingPaymentCodes);
        } else if ($paymentType === 'xendit') {
            $xenditAcceptingPaymentCodes = [
                "idr",
                "php",
                "usd",
                "vnd",
                "thb",
                "myr",
                "sgd",
            ];

            return in_array($currencyCode, $xenditAcceptingPaymentCodes);
        } else if ($paymentType === 'himalayan_bank') {
            // Himalayan Bank accepts USD, NPR and THB is only for testing environment
            $himalayanBankAcceptingPaymentCodes = array_filter([
                "usd",
                "npr",
                (config('travel-sass.himalayan_bank_checkout_url') === 'https://core.demo-paco.2c2p.com/') ? "thb" : null,
            ]);

            return in_array($currencyCode, $himalayanBankAcceptingPaymentCodes);
        } else {
            return true;
        }
    }
}
