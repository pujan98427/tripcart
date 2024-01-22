<?php

//declare(strict_types = 1);

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\Payment\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function pay(string $paymentGatewayType)
    {
        $redirectLink = $this->paymentService->createPayment($paymentGatewayType);

        return redirect()->away($redirectLink);
    }

    public function success(Request $request, string $paymentGatewayType)
    {
        if ($this->paymentService->processPayment($paymentGatewayType, $request->toArray())) {
            return redirect()
                ->route('payments.message')
                ->with('success', 'Transaction complete.');
        }
        
        return redirect()
            ->route('payments.message')
            ->with('error', 'Something went wrong.');
    }

    public function cancel(): void
    {
        dd("cancel");
    }

    public function message(): void
    {
        dump("Success msg", Session::get('success'));
        dump("Error error", Session::get('error'));
        dd("Message page");
    }
}
