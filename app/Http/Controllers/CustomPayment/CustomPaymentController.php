<?php

namespace App\Http\Controllers\CustomPayment;

use App\Enums\PaymentGatewayType;
use App\Enums\PaymentStatusType;
use App\Services\Payment\CustomPaymentService as PaymentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomPayment\PaymentRequest;
use App\Models\CustomPayment\CustomPayment;
use App\Response\ApiResponse;
use App\Services\Booking\AcceptedCurrencyService;
use App\Services\CustomPayment\CustomBookingService;
use App\Services\CustomPayment\CustomPaymentService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use App\Services\Booking\BookingService;
use Illuminate\Support\Facades\Session;

class CustomPaymentController extends Controller
{
    use AgencyHomePage;
    /**
     * @var CustomBookingService
     */
    protected $customBookingService;
    protected $customPaymentService;
    protected $credentialService;
    protected $paymentService;

    /**
     * CustomBookingController constructor.
     *
     * @param CustomBookingService $customBookingService
     */
    public function __construct(CustomBookingService $customBookingService, CustomPaymentService $customPaymentService, UserPaymentGatewayCredentialService $credentialService, PaymentService $paymentService)
    {
        $this->customBookingService = $customBookingService;
        $this->customPaymentService = $customPaymentService;
        $this->credentialService = $credentialService;
        $this->paymentService = $paymentService;
    }
    public function index()
    {
        return $this->customBookingService->filters(request());
    }

    public function payment($paymentFlag)
    {
        $details = $this->customPaymentService->show($paymentFlag);
        if ($details['data']) {
            $agency = agency();
            if ($details['type'] == 'custom-booking' && $details['data']['current_travelers'] >= $details['data']['max_travelers']) {
                return view('frontend.payment.no-longer-link', [
                    'home' => $this->useAgencyHomePage($agency)
                ]);
            }
            $type = '';
            $bookingDetail = [];
            if ($details) {
                $type = $details['type'];
                $bookingDetail = $details['data'];
            }
            $show_authorize_button = false;
            $authorize_net_keys = null;
            
            $defaultConsent = $this->credentialService->defaultConsent();
            $payment_gateway_id = $defaultConsent ? $defaultConsent->payment_gateway_id : 0;
            $paymentGateways = $this->credentialService->paymentGatewaysWithDefaultTop($payment_gateway_id);
            $paymentTitle = 'Payment';
            if($bookingDetail && isset($bookingDetail['trip']) && isset($bookingDetail['trip']['name'])){
                $paymentTitle = $bookingDetail['trip']['name'];
            } else {
                $paymentTitle = $bookingDetail['title'];
            }
            //check if paymentGateways has authorize.net
            foreach ($paymentGateways as $paymentGateway) {
                if ($paymentGateway->type == PaymentGatewayType::AUTHORIZE_NET) {
                    $show_authorize_button = true;
                    $authorize_net_keys = [];
                    foreach ($paymentGateway->credentialFields as $credentialField) {
                        $authorize_net_keys[$credentialField['field_name']] = Crypt::decryptString($credentialField->agencyCredential->value);
                    }
                }
            }
            $currencySymbol = BookingService::getCodeBasedOnSymbol();

            $sessionKey = $this->customPaymentService->getSessionKeyForOnsiteCustomPayment($paymentFlag);

            if (Session::has("{$sessionKey}_refresh") && Session::get("{$sessionKey}_refresh") == true) {
                Session::forget($sessionKey);
                Session::forget("{$sessionKey}_fail");
                Session::forget("{$sessionKey}_refresh");
            }
            // As its initiated at first, so if the page is refreshed, then the session will be cleared
            Session::forget("{$sessionKey}_refresh");
            Session::put("{$sessionKey}_refresh", true);
            
            return view('frontend.custom-payments', compact('type', 'bookingDetail', 'paymentGateways', 'defaultConsent','show_authorize_button','authorize_net_keys', 'currencySymbol', 'paymentTitle', 'sessionKey'));
        }
        abort(404);
    }
    public function filters(Request $request)
    {
        return $this->customPaymentService->filters($request);
    }
    public function show($paymentType, $bookingCode)
    {
        return $this->customBookingService->show($paymentType, $bookingCode);
    }
    public function details($paymentCode)
    {
        $path          = public_path('js/nationalities.json');
        $nationalities = File::get($path);
        $nationalities = json_decode($nationalities, true);
        return ApiResponse::success([
            'nationalities' => $nationalities,
            'data' => $this->customPaymentService->details($paymentCode)
        ], 'success');
    }
    public function lists($paymentFlag)
    {
        return $this->customPaymentService->lists($paymentFlag);
    }
    public function destroy($bookingCode)
    {
        return $this->customBookingService->destroy($bookingCode);
    }
    public function bulkDelete()
    {
        if (request()->has('bookingCodes')) {
            return $this->customBookingService->bulkDelete(request('bookingCodes'));
        }
    }

    public function paymentStore($paymentID, PaymentRequest $request)
    {
        $agency = agency();
        $navigations = agency()->navigationMenuProvider();
        $currencyCode = strtolower(BookingService::getCodeBasedOnSymbol($agency->currency_symbol));

        $paymentType = $request->get('payment_type');
        $checkCurrencyValidation = AcceptedCurrencyService::isCurrencyAccepted($currencyCode, $paymentType);
        if (!$checkCurrencyValidation) {
            return view('frontend.payment.fail', [
                'error' => 'Currency is not accepted by the payment gateway.',
                'checkout' => request()->url(),
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }
        
        $bookingPayment = $this->customPaymentService->save($paymentID, $request);
        $onSitePayments = ['razor_pay'];
        if (in_array($paymentType, $onSitePayments)) {
            // Update the payment status to pending
            $this->customPaymentService->createPayment(PaymentStatusType::PENDING, $bookingPayment, $paymentType);
            $sessionKey = $this->customPaymentService->getSessionKeyForOnsiteCustomPayment($paymentID);
            $paymentScript = $this->customPaymentService->getInitiatingPaymentPayload(
                strtoupper($currencyCode),
                $bookingPayment,
                $paymentType
            );
            if ($sessionKey && $paymentScript) {
                // Clear any previous session data
                Session::forget($sessionKey);
                Session::forget("{$sessionKey}_fail");
                Session::forget("{$sessionKey}_refresh");

                // Set new session data with expiry
                Session::put($sessionKey, [
                    'booking' => $bookingPayment,
                    'payment_type' => $paymentType,
                    'script' => $paymentScript,
                ], now()->addMinutes(5));

                Session::put("{$sessionKey}_fail", [
                    'payment' => $bookingPayment,
                    'message' => '',
                    'checkout' => route(
                        'payments.custom',
                        ['payment_flag' => $paymentID]
                    ),
                    'home' => $this->useAgencyHomePage(),
                    'navigations' => $navigations
                ], now()->addMinutes(10));

                // To check if the page is refreshed or left in between while payment
                Session::put("{$sessionKey}_refresh", false);

                return redirect()->to(request()->url());
            }
            // show error message if session value is not created
            return view('custom-payment.cancel', [
                'payment' => $bookingPayment,
                'message' => 'Payment session value is not created.', // need to update this and add in translations
                'checkout' => route(
                    'payments.custom',
                    ['payment_flag' => $paymentID]
                ),
                'home' => $this->useAgencyHomePage(),
                'navigations' => $navigations
            ]);
        }
        // amount is the same as the booking amount
        return redirect()->away($this->paymentService->processPayment($bookingPayment, $paymentType));
    }

    // For onsite payments
    public function processOnSiteCustomPayment(Request $request)
    {
        $sessionKey = $request['session_key'];
        if (!$request->has('razorpay_payment_id')) {
            // User cancelled or payment failed
            Session::forget($sessionKey);
            Session::forget("{$sessionKey}_refresh");
            $cancelData = Session::pull("{$sessionKey}_fail");
            return view('custom-payment.cancel', $cancelData);
        }
        $sessionData = Session::pull($sessionKey);
        $failSessionKey = "{$sessionKey}_fail";
        Session::forget($sessionKey);
        Session::forget($failSessionKey);
        Session::forget("{$sessionKey}_refresh");
        $paymentType = $sessionData['payment_type'] ?? null;
        $booking = $sessionData['booking'] ?? null;
        if (!$paymentType || !$booking) {
            $cancelData = Session::pull("{$sessionKey}_fail");
            return view('custom-payment.cancel', $cancelData);
        }
        Session::put("{$paymentType}_{$booking->payment_flag}", $request['razorpay_payment_id']);
        return redirect()->away($this->paymentService->processPayment($booking, $paymentType));
    }

    public function cancel($paymentCode, $paymentFlag, Request $request)
    {
        $payment = CustomPayment::where('payment_code', $paymentCode)->first();
        if ($payment) {
            $this->paymentService->cancelPayment($payment);
            $message = 'Your payment has been cancelled';
            if (in_array("declined", \request()->segments())) {
                $message = 'Payment has been declined. Please check your card details and try again.';
            }
            $navigations = agency()->navigationMenuProvider();

            return view('custom-payment.cancel', [
                'payment' => $payment,
                'message' => $message,
                'checkout' => route(
                    'payments.custom',
                    ['payment_flag' => $paymentFlag]
                ),
                'home' => $this->useAgencyHomePage(),
                'navigations' => $navigations
            ]);
        }
        return redirect()->to(route('payments.fail'));
    }

    public function success($paymentCode, $paymentFlag, Request $request)
    {
        $payment = CustomPayment::with(['bookingTravelers','invoiceTravelers'])->where('payment_code', $paymentCode)->where('agency_id', agency('id'))->first();
        $resource = $this->customPaymentService->show($paymentFlag);
        if ($payment && $resource) {
            $this->paymentService->success($request->toArray(), $payment);
            $bookingType = $resource['type'];
            $bookingData = $resource['data'];
            $rate = '';
            $traveler_size = '';
            if ($bookingType == 'custom-booking') {
                if ($bookingData['payment_type'] == 0) {
                    $traveler_size = $bookingData['max_travelers'];
                    $rate = floor($bookingData['price'] / $traveler_size * 100) / 100;
                } else if ($bookingData['payment_type'] == 1) {
                    $rate = $bookingData['price'];
                    $traveler_size = 1;
                }
            }
            $paymentGateway = $this->customPaymentService->paymentGateway($payment);
            if($bookingType == 'custom-booking'){
                $travelerDetail = $payment->bookingTravelers;
            }else if($bookingType == 'invoice'){
                $travelerDetail = $payment->invoiceTravelers;
            }
            return view('custom-payment.success', [
                'payment' => $payment,
                'traveler_details' => $travelerDetail?$travelerDetail->map(function ($traveler){
                    return [
                        'name' => trim("{$traveler->honorific} {$traveler->first_name} {$traveler->last_name}"),
                        'email' => $traveler->email,
                        'notes' => $traveler->notes,
                    ];
                }):[],
                'type' => $bookingType,
                'booking' => $bookingData,
                'rate' => $rate,
                'traveler_size' => $traveler_size,
                'paymentGateway' => $paymentGateway->name,
            ]);
        }
        return redirect()->to(route('payments.fail'));
    }
}
