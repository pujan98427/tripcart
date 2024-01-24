<?php

//declare(strict_types = 1);

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payment\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function pay(string $paymentGatewayType, Booking $order): RedirectResponse
    {
        if ($order->completedPayment) {
            return redirect()
                ->route('payments.message')
                ->with('error', 'Order has already been completed');
        }

        $redirectLink = $this->paymentService->processPayment($order, $paymentGatewayType);

        return redirect()->away($redirectLink);
    }

    public function success(Request $request, string $paymentGatewayType): RedirectResponse
    {
        if ($this->paymentService->success($paymentGatewayType, $request->toArray())) {
            return redirect()
                ->route('payments.message')
                ->with('success', 'Transaction complete.');
        }

        return redirect()
            ->route('payments.message')
            ->with('error', 'Something went wrong.');
    }

    public function cancel(string $paymentGatewayType, Payment $payment): RedirectResponse
    {
        $message = 'Something went wrong.';
        if ($payment->booking && $payment->booking->user_id !== auth()->id()) {
            $message = 'Your are not allowed to cancel this payment';
        } elseif ($this->paymentService->cancelPayment($paymentGatewayType, $payment)) {
            $message = 'Your payment has been cancelled';
        }

        return redirect()
            ->route('payments.message')
            ->with('error', $message);
    }

    public function message(): void
    {
        dump("Success msg", Session::get('success'));
        dump("Error error", Session::get('error'));
        dd("Message page");
    }
}
