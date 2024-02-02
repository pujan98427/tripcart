<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\ExtraService;
use App\Services\Payment\PaymentService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly UserPaymentGatewayCredentialService $credentialService,
        private readonly PaymentService $paymentService,
    ) {
    }

    public function index(string $domain)
    {
        $paymentGateways = $this->credentialService->getPaymentGateways($domain);
        $extraServices = ExtraService::query()
            ->with('extra_service_items')
            ->where('user_id', auth()->id()) // it shall be updated with the trip check
            ->get();

        return view('frontend.checkout', compact('paymentGateways', 'extraServices'));
    }

    public function store(string $domain, Request $request)
    {
        if ($request->get('payment_type') === null || $request->get('amount') === null) {
            return redirect()->to(route('checkout', ['account' => $domain]));
        }

        // Remove this code after booking has been created in frontend
        $agency = Agency::whereDomain($domain)->first();
        /** @var Booking $booking */
        $booking = Booking::query()->create([
            'user_id' => $agency->user_id,
            'amount' => $request->get('amount'),
        ]);

        return redirect()->away($this->paymentService->processPayment($booking, $request->get('payment_type')));
    }
}
