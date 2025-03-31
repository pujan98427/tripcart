<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Booking\AcceptedCurrencyService;
use App\Services\Booking\BookingService;
use App\Services\Payment\PaymentService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    use AgencyHomePage;
    public function pay(Request $request)
    {
        $agency = agency();
        $navigations = agency()->navigationMenuProvider();
        $booking = Booking::where('id', $request->get('booking_id'))->first();

        // Validate that the requested currency code is accepted by the payment gateway
        $currencyCode = strtolower(BookingService::getCodeBasedOnSymbol($agency->currency));

        $checkCurrencyValidation = AcceptedCurrencyService::isCurrencyAccepted($currencyCode, $request->get('payment_type'));
        if (!$checkCurrencyValidation) {
            return view('frontend.payment.fail', [
                'error' => 'Currency is not accepted by the payment gateway.',
                'navigations' => $navigations,
                'home' => $this->useAgencyHomePage($agency)
            ]);
        }
        $booking->paying_due_amount = true;
        if ($request->razorpay_payment_id) {
            Session::put("booking_razor_pay_$booking->id", $request->razorpay_payment_id);
        }
        return redirect()->away($this->paymentService->processPayment($booking, $request->get('payment_type')));

    }
}
