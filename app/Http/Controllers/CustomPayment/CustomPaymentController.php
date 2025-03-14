<?php

namespace App\Http\Controllers\CustomPayment;

use App\Enums\PaymentGatewayType;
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
            if ($details['type'] == 'custom-booking' && $details['data']['current_travelers'] >= $details['data']['max_travelers']) {
                $agency = agency();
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

            return view('frontend.custom-payments', compact('type', 'bookingDetail', 'paymentGateways', 'defaultConsent','show_authorize_button','authorize_net_keys'));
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
        $currencyCode = strtolower(BookingService::getCodeBasedOnSymbol($agency->currency));
        $checkCurrencyValidation = AcceptedCurrencyService::isCurrencyAccepted($currencyCode, $request->get('payment_type'));
        if (!$checkCurrencyValidation) {
            return view('frontend.payment.fail', [
                'error' => 'Currency is not accepted by the payment gateway.',
                'checkout' => request()->url(),
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }
        $bookingPayment = $this->customPaymentService->save($paymentID, $request);
        return redirect()->away($this->paymentService->processPayment($bookingPayment, $request->get('payment_type')));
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
        }else if($paymentType === 'global_ime') {
            $globalImeBankAcceptingPaymentCodes = [
                'npr',
                'inr',
                'usd'
            ];
            return in_array($currencyCode, $globalImeBankAcceptingPaymentCodes);
        }else {
            return true;
        }
    }
}
