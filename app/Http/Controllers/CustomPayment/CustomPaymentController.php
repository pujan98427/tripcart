<?php

namespace App\Http\Controllers\CustomPayment;

use App\Enums\PaymentGatewayType;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomPayment\PaymentRequest;
use App\Services\CustomPayment\CustomBookingService;
use App\Services\CustomPayment\CustomPaymentService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Http\Request;

class CustomPaymentController extends Controller
{
    /**
     * @var CustomBookingService
     */
    protected $customBookingService;
    protected $customPaymentService;
    protected $credentialService;

    /**
     * CustomBookingController constructor.
     *
     * @param CustomBookingService $customBookingService
     */
    public function __construct(CustomBookingService $customBookingService, CustomPaymentService $customPaymentService, UserPaymentGatewayCredentialService $credentialService)
    {
        $this->customBookingService = $customBookingService;
        $this->customPaymentService = $customPaymentService;
        $this->credentialService = $credentialService;
    }
    public function index()
    {
        return $this->customBookingService->filters(request());
    }

    public function payment($paymentFlag)
    {
        $details = $this->customPaymentService->show($paymentFlag);
        $type = '';
        $bookingDetail = [];
        if ($details) {
            $type = $details['type'];
            $bookingDetail = $details['data'];
        }
        $defaultConsent = $this->credentialService->defaultConsent();
        $payment_gateway_id = $defaultConsent ? $defaultConsent->payment_gateway_id : 0;
        $paymentGateways = collect($this->credentialService->paymentGatewaysWithDefaultTop($payment_gateway_id))->where('type','!=', PaymentGatewayType::BOOK_NOW_AND_PAY_LATER->value);
        return view('frontend.custom-payments', compact('type', 'bookingDetail','paymentGateways','defaultConsent'));
    }
    public function show($paymentType, $bookingCode)
    {
        return $this->customBookingService->show($paymentType, $bookingCode);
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
        dd($paymentID, $request->all());
    }
}
