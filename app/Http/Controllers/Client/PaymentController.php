<?php

namespace App\Http\Controllers\Client;

use App\Enums\PaymentStatusType;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Booking\AcceptedCurrencyService;
use App\Services\Booking\BookingService;
use App\Services\Booking\OnPagePaymentService;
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

        $paymentType = $request->get('payment_type');
        $checkCurrencyValidation = AcceptedCurrencyService::isCurrencyAccepted($currencyCode, $paymentType);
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

        // Onsite payments
        $onSitePayments = ['razor_pay'];
        if (in_array($paymentType, $onSitePayments)) {
            $payment = OnPagePaymentService::createPayment(
                PaymentStatusType::PENDING,
                $booking,
                $paymentType
            );

            $sessionKey = "client_booking_{$booking->agency_id}_{$booking->id}";

            $paymentScript = OnPagePaymentService::getInitiatingPaymentPayload(
                strtoupper($currencyCode),
                $booking->trip,
                $booking,
                $payment,
                $paymentType
            );

            $checkoutRoute = url(userDomain() . "/" . data_get($agency->seo, 'client_account') . "/dashboard/?booking=" . $booking->slug);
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
                    'payment' => $payment,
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
        return redirect()->away($this->paymentService->processPayment($booking, $request->get('payment_type')));
    }

    // For onsite payments
    public function processOnSitePayment(Request $request)
    {
        $sessionKey = $request['session_key'];
        $failSessionKey = "{$sessionKey}_fail";
        $cancelData = Session::get($failSessionKey);
        $sessionData = Session::get($sessionKey);
        $booking = $sessionData['booking'] ?? null;
        $payment = $sessionData['payment'] ?? null;
        if (!$request->has('razorpay_payment_id')) {
            // User cancelled or payment failed
            if ($payment) {
                $payment->delete();
            }
            Session::forget($sessionKey);
            Session::forget($failSessionKey);
            Session::forget("{$sessionKey}_refresh");
            return view('frontend.payment.cancel', $cancelData);
        }
        Session::forget($sessionKey);
        Session::forget($failSessionKey);
        Session::forget("{$sessionKey}_refresh");
        $paymentType = $sessionData['payment_type'] ?? null;
        if (!$paymentType || !$booking) {
            return view('frontend.payment.cancel', $cancelData);
        }
        Session::put("{$paymentType}_{$booking->id}", $request['razorpay_payment_id']);
        $payments = Payment::where('booking_id', $booking->id)->whereNot('id', $payment->id)->get();
        foreach ($payments as $payment) {
            $payment->delete();
        }
        return redirect()->away($this->paymentService->processPayment($booking, $paymentType));
    }
}
