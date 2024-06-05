<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\PaymentPlan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Cashier\Cashier;

class StripeCheckoutController extends Controller
{
    public function cancel()
    {
        $subscribed = Auth::user()->subscriptions()->active()->latest()->first();
        if (!$subscribed) {
            return response()->json([
                'message' => 'You haven\'t subscribed to any plan'
            ], 400);
        }

        if (Auth::user()->subscription($subscribed->name)->onGracePeriod()) {
            return response()->json([
                'message' => 'You have already unsubscribed'
            ], 200);
        }

        Auth::user()->subscription($subscribed->name)->cancel();

        return response()->json([
            'message' => 'Subscription cancelled successfully'
        ], 200);
    }

    public function create(string $planString)
    {
        $subscribed = Auth::user()->subscriptions()->active()->latest()->first();
        if ($subscribed) {
            $subscribedPlan = $this->getPaymentPlan($subscribed->name);
            return view('stripe.subscribed', compact('subscribedPlan'));
        }

        $priceKey = "";
        if (str_ends_with($planString, 'monthly')) {
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
            $priceKey = $plan->monthly_price_key;
        } else if (str_ends_with($planString, 'annual')) {
            $plan = PaymentPlan::whereAnnualStripeString($planString)->first();
            $priceKey = $plan->annual_price_key;
        } else {
            abort(404);
        }

        return Auth::user()->newSubscription($planString, $priceKey)
            ->skipTrial()
            ->allowPromotionCodes()
            ->checkout([
                'billing_address_collection' => 'required',
                'automatic_tax[enabled]' => false,
                'success_url' => route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe-checkout-error')
            ]);
    }

    public function success(Request $request)
    {
        $checkoutSession = Auth::user()->stripe()->checkout->sessions->retrieve($request->get('session_id'));

        $session = [
            'date' => Carbon::createFromTimestamp($checkoutSession->created),
            'amount' => Cashier::formatAmount($checkoutSession->amount_total, $checkoutSession->currency)
        ];

        return view('stripe.success', compact('session'));
    }

    public function error()
    {
        return view('stripe.error');
    }

    private function getPaymentPlan(string $planString): ?PaymentPlan
    {
        if (str_ends_with($planString, 'monthly')) {
            return PaymentPlan::whereMonthlyStripeString($planString)->first();
        }
        if (str_ends_with($planString, 'annual')) {
            return PaymentPlan::whereAnnualStripeString($planString)->first();
        }
        return null;
    }
}
