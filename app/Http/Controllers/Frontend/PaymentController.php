<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Trip;
use App\Response\ApiResponse;
use App\Services\Payment\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function success(Request $request, string $domain, Payment $payment): View|RedirectResponse
    {
        $paymentDetail = $this->paymentService->success($request->toArray(), $payment);

        $agency = Agency::where('domain', $domain)->first();

        $booking = Booking::with(['travellers', 'bookkeepings'])->where('user_id', $agency->user_id)
            ->where('id', $paymentDetail->booking_id)
            ->first();

        $trip = Trip::where('id', $booking->trip_id)
            ->where('user_id', $booking->user_id)
            ->first(['duration_type', 'duration_value_day', 'name']);

        $endsOn = Carbon::parse($booking->starts_at);

        if (strtolower($trip->duration_type) === 'day') {
            $endsOn->addDays($trip->duration_value_day);
        } else {
            $endsOn->addHours($trip->duration_value_day);
        }

        if (!$booking) {
            return redirect()->to(route('payments.fail', ['account' => $domain]));
        }

        $paymentProcessor = PaymentGateway::where('id', $paymentDetail->payment_gateway_id)->first('name');

        if ($paymentDetail) {
            return view('frontend.payment.success', [
                'payment' => $paymentDetail,
                'booking' => $booking,
                'paymentProcessor' => $paymentProcessor->name,
                'endsOn' => $endsOn,
                'trip' => $trip
            ]);
        }

        return redirect()->to(route('payments.fail', ['account' => $domain]));
    }

    public function fail(): View
    {
        return view('frontend.payment.fail');
    }

    public function cancel(string $domain, Payment $payment): View
    {
        $message = 'Something went wrong.';
        if ($payment->booking && $payment->booking->user->agency->domain !== $domain) {
            $message = 'Your are not allowed to cancel this payment';
        } elseif ($this->paymentService->cancelPayment($payment)) {
            $message = 'Your payment has been cancelled';
        }

        return view('frontend.payment.cancel', compact('payment', 'message'));
    }

    public function book(Request $request): JsonResponse
    {
        // Remove this code after booking has been created in frontend
        /** @var Booking $booking */
        $booking = Booking::query()->create([
            'user_id' => auth()->id(),
            'amount' => $request->get('amount'),
        ]);

        return ApiResponse::success(
            ['link' => $this->paymentService->processPayment($booking, $request->get('paymentType'))]
        );
    }
}
