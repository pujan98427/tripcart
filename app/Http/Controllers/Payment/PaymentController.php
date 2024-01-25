<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Response\ApiResponse;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function pay(string $paymentGatewayType, Booking $booking): RedirectResponse
    {
        if ($booking->completedPayment) {
            return redirect()
                ->route('payments.message')
                ->with('error', 'Order has already been completed');
        }

        $redirectLink = $this->paymentService->processPayment($booking, $paymentGatewayType);

        return redirect()->away($redirectLink);
    }

    public function success(Request $request, string $paymentGatewayType, Payment $payment): View
    {
        $paymentDetail = $this->paymentService->success($paymentGatewayType, $request->toArray(), $payment);

        return view('payment.success', ['payment' => $paymentDetail]);
    }

    public function cancel(string $paymentGatewayType, Payment $payment): View
    {
        $message = 'Something went wrong.';
        if ($payment->booking && $payment->booking->user_id !== auth()->id()) {
            $message = 'Your are not allowed to cancel this payment';
        } elseif ($this->paymentService->cancelPayment($paymentGatewayType, $payment)) {
            $message = 'Your payment has been cancelled';
        }

        return view('payment.cancel', compact('payment', 'message'));
    }

    public function book(Request $request): JsonResponse
    {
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
