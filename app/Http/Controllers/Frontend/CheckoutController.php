<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreBookingRequest;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\ExtraService;
use App\Models\Trip;
use App\Models\TripDate;
use App\Models\TripExtraService;
use App\Models\TripPriceCategory;
use App\Services\Booking\BookingService;
use App\Services\Payment\PaymentService;
use App\Services\TripDate\CheckoutDateExistsService;
use App\Services\TripDate\CheckoutDurationService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Traits\AgencyHomePage;
use App\Traits\Checkout\CheckoutURI;

class CheckoutController extends Controller
{
    use AgencyHomePage, CheckoutURI;

    public function __construct(
        private readonly UserPaymentGatewayCredentialService $credentialService,
        private readonly PaymentService                      $paymentService,
    ) {
    }

    public function index(string $domain, Request $request)
    {
        $currency = Agency::where('domain', $domain)->first()->currency;

        if (
            !$request->query('trip')
            && !$request->query('reference')
            && !$request->query('on')
        ) {
            return abort(404, 'please provide query string to get');
        }

        $paymentGateways = $this->credentialService->getPaymentGateways($domain);

        $trip = Trip::with(['prices' => fn ($query) => $query->with('groupDiscounts'), 'defaultImage.image'])
            ->where('slug', $request->query('trip'))
            ->where('is_active', 1)
            ->first();

        if (!$trip) {
            return abort(404, 'Tour not found');
        }
        //Check if trip has extra services
        $tripExtraServiceIds = TripExtraService::where('trip_id', $trip->id)
            ->pluck('extra_service_id')
            ->toArray();

        $extraServices = [];

        if(count($tripExtraServiceIds) > 0){
            $extraServices = ExtraService::query()
                ->with('extra_service_items')
                ->has('extra_service_items', '>', '0')
                ->where('user_id', $trip->user_id)
                ->where('status',1)
                ->whereIn('id', $tripExtraServiceIds)
                ->get();
        }
        $date = TripDate::with(['prices' => fn ($query) => $query->with('groupDiscounts')])
            ->where('trip_id', $trip->id)
            ->where('slug', $request->query('reference'))
            ->first();

        if (!$date || $date->prices->count() < 1) {
            return abort(404, 'Tour date not found');
        }

        $priceCategories = TripPriceCategory::whereIn('id', $date->prices->pluck('trip_price_category_id'))
            ->where('status', 1)
            ->orderBy('is_default', 'DESC')
            ->get(['label', 'localized', 'id']);

        $isCheckoutDateAllowed = CheckoutDateExistsService::setStartDate($date->starting_at)
            ->setFrequency($date->repeats)
            ->setEndDate(Carbon::parse($request->query('on'))->addDays(28))
            ->check($request->query('on'));

        if (!$isCheckoutDateAllowed) {
            return abort(404, 'Departure date is not applicable');
        }

        $tripDates = CheckoutDurationService::generate($request->query('on'), $trip->duration_value_day, $trip->duration_type);
        $navigations = Agency::where('domain', $domain)->first()->navigationMenuProvider();

        return view('frontend.checkout', compact('paymentGateways', 'extraServices', 'priceCategories', 'trip', 'date', 'tripDates', 'currency', 'navigations'));
    }

    public function customDomainIndex(Request $request)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;
        $currency = $agency->currency;

        if (
            !$request->query('trip')
            && !$request->query('reference')
            && !$request->query('on')
        ) {
            return abort(404, 'please provide query string to get');
        }

        $paymentGateways = $this->credentialService->getPaymentGateways($domain);

        $trip = Trip::with(['prices' => fn ($query) => $query->with('groupDiscounts'), 'defaultImage.image'])
            ->where('slug', $request->query('trip'))
            ->where('is_active', 1)
            ->first();

        if (!$trip) {
            return abort(404, 'Tour not found');
        }
        //Check if trip has extra services
        $tripExtraServiceIds = TripExtraService::where('trip_id', $trip->id)
            ->pluck('extra_service_id')
            ->toArray();

        $extraServices = [];

        if(count($tripExtraServiceIds) > 0){
            $extraServices = ExtraService::query()
                ->with('extra_service_items')
                ->has('extra_service_items', '>', '0')
                ->where('user_id', $trip->user_id)
                ->where('status',1)
                ->whereIn('id', $tripExtraServiceIds)
                ->get();
        }
        $date = TripDate::with(['prices' => fn ($query) => $query->with('groupDiscounts')])
            ->where('trip_id', $trip->id)
            ->where('slug', $request->query('reference'))
            ->first();

        if (!$date || $date->prices->count() < 1) {
            return abort(404, 'Tour date not found');
        }

        $priceCategories = TripPriceCategory::whereIn('id', $date->prices->pluck('trip_price_category_id'))
            ->where('status', 1)
            ->orderBy('is_default', 'DESC')
            ->get(['label', 'localized', 'id']);

        $isCheckoutDateAllowed = CheckoutDateExistsService::setStartDate($date->starting_at)
            ->setFrequency($date->repeats)
            ->setEndDate(Carbon::parse($request->query('on'))->addDays(28))
            ->check($request->query('on'));

        if (!$isCheckoutDateAllowed) {
            return abort(404, 'Departure date is not applicable');
        }

        $tripDates = CheckoutDurationService::generate($request->query('on'), $trip->duration_value_day, $trip->duration_type);
        $navigations = Agency::where('domain', $domain)->first()->navigationMenuProvider();

        return view('frontend.checkout', compact('paymentGateways', 'extraServices', 'priceCategories', 'trip', 'date', 'tripDates', 'currency', 'navigations'));
    }

    public function store(string $domain, StoreBookingRequest $request)
    {
        $request->person = array_map(function ($item) {
            $item['name'] = $item['firstName'] . ' ' . $item['lastName'];
            return $item;
        }, $request->person);

        $agency = Agency::where('domain', $domain)->first();

        if (!$agency) {
            // TODO: create a blade file and render
            return abort(404);
        }

        $checkoutRoute = $this->checkoutURI(
            $this->useAgencyHomePage('', $agency),
            $request->query('trip'),
            $request->query('reference'),
            $request->query('on'),
            'self_checkout'
        );

        if ($request->get('payment_type') === null || $request->get('amount') === null) {
            return redirect()->to($checkoutRoute);
        }

        $trip = Trip::with(['prices' => fn ($query) => $query->with('groupDiscounts')])
            ->where('slug', $request->query('trip'))
            ->where('is_active', 1)
            ->first();

        if (!$trip) {
            return view('frontend.payment.fail', [
                'error' => 'Tour does not exist.',
                'checkout' => $checkoutRoute,
                'home' => $this->useAgencyHomePage('', $agency)
            ]);
        }

        $date = TripDate::with(['prices' => fn ($query) => $query->with('groupDiscounts')])
            ->where('trip_id', $trip->id)
            ->where('slug', $request->query('reference'))
            ->first();

        if (!$date || $date->prices->count() < 1) {
            return view('frontend.payment.fail', [
                'error' => 'Tour date and date price is not configured.',
                'checkout' => $checkoutRoute,
                'home' => $this->useAgencyHomePage('', $agency)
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
                'home' => $this->useAgencyHomePage('', $agency)
            ]);
        }

        BookingService::setUserId($agency->user_id);

        BookingService::setCategoryAccounting($request->category)->setExtraAccounting($request->extra);
        BookingService::setTripDatePrice($date->prices);
        BookingService::setTripPrice($trip->prices);

        BookingService::setTraveller($request->person);

        if (!BookingService::verifyDetails($request->amount, $request->discount)) {
            return view('frontend.payment.fail', [
                'error' => 'Verification of the tour price failed or is altered while requesting.',
                'checkout' => $checkoutRoute,
                'home' => $this->useAgencyHomePage('', $agency)
            ]);
        }

        $booking = BookingService::save($request->amount, $request->discount, $request->query('on'), $trip->id);

        return redirect()->away($this->paymentService->processPayment($booking, $request->get('payment_type')));
    }

    public function customDomainStore(StoreBookingRequest $request)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;
        $request->person = array_map(function ($item) {
            $item['name'] = $item['firstName'] . ' ' . $item['lastName'];
            return $item;
        }, $request->person);

        if (!$agency) {
            // TODO: create a blade file and render
            return abort(404);
        }

        $checkoutRoute = $this->checkoutURI(
            $this->useAgencyHomePage('', $agency),
            $request->query('trip'),
            $request->query('reference'),
            $request->query('on'),
            'self_checkout'
        );

        if ($request->get('payment_type') === null || $request->get('amount') === null) {
            return redirect()->to($checkoutRoute);
        }

        $trip = Trip::with(['prices' => fn ($query) => $query->with('groupDiscounts')])
            ->where('slug', $request->query('trip'))
            ->where('is_active', 1)
            ->first();

        if (!$trip) {
            return view('frontend.payment.fail', [
                'error' => 'Tour does not exist.',
                'checkout' => $checkoutRoute,
                'home' => $this->useAgencyHomePage('', $agency)
            ]);
        }

        $date = TripDate::with(['prices' => fn ($query) => $query->with('groupDiscounts')])
            ->where('trip_id', $trip->id)
            ->where('slug', $request->query('reference'))
            ->first();

        if (!$date || $date->prices->count() < 1) {
            return view('frontend.payment.fail', [
                'error' => 'Tour date and date price is not configured.',
                'checkout' => $checkoutRoute,
                'home' => $this->useAgencyHomePage('', $agency)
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
                'home' => $this->useAgencyHomePage('', $agency)
            ]);
        }

        BookingService::setUserId($agency->user_id);

        BookingService::setCategoryAccounting($request->category)->setExtraAccounting($request->extra);
        BookingService::setTripDatePrice($date->prices);
        BookingService::setTripPrice($trip->prices);

        BookingService::setTraveller($request->person);

        if (!BookingService::verifyDetails($request->amount, $request->discount)) {
            return view('frontend.payment.fail', [
                'error' => 'Verification of the tour price failed or is altered while requesting.',
                'checkout' => $checkoutRoute,
                'home' => $this->useAgencyHomePage('', $agency)
            ]);
        }

        $booking = BookingService::save($request->amount, $request->discount, $request->query('on'), $trip->id);

        return redirect()->away($this->paymentService->processPayment($booking, $request->get('payment_type')));
    }
}
