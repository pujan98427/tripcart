<?php

namespace App\Http\Controllers\CustomPayment;

use App\Enums\PaymentGatewayType;
use App\Services\Payment\CustomPaymentService as PaymentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomPayment\PaymentRequest;
use App\Models\CustomPayment\CustomPayment;
use App\Response\ApiResponse;
use App\Services\CustomPayment\CustomBookingService;
use App\Services\CustomPayment\CustomPaymentService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;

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
                abort(404);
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
        $payment = CustomPayment::with(['bookingTraveler','invoiceTraveler'])->where('payment_code', $paymentCode)->where('agency_id', agency('id'))->first();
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
                    $rate = $bookingData['price'] / $traveler_size;
                } else if ($bookingData['payment_type'] == 1) {
                    $rate = $bookingData['price'];
                    $traveler_size = 1;
                }
            }
            $paymentGateway = $this->customPaymentService->paymentGateway($payment);
            $travelerDetail= $payment->bookingTraveler?$payment->bookingTraveler:$payment->invoiceTraveler;
            $honorific = $travelerDetail->honorific??'';
            return view('custom-payment.success', [
                'payment' => $payment,
                'traveler_detail' => [
                    'name'=>trim("$honorific $travelerDetail->first_name  $travelerDetail->last_name"),
                    'email'=>$travelerDetail->email
                ],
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
