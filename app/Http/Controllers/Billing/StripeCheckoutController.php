<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\PaymentPlan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Cashier\Cashier;

use Stripe\Stripe;
use Stripe\Customer;
use Stripe\Checkout\Session;
use Stripe\Subscription;
use Stripe\InvoiceItem;
use Stripe\Invoice;

class StripeCheckoutController extends Controller
{
    protected $stripe;
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $this->stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
    }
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
        $user = Auth::user();
        $subscribed =$user->subscriptions()->active()->latest()->first();
        if ($subscribed) {
            $subscribedPlan = $this->getPaymentPlan($subscribed->name);
            return view('stripe.subscribed', compact('subscribedPlan'));
        }
        $priceKey = "";
        $planID = "";
        if (str_ends_with($planString, 'monthly')) {
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
            $priceKey = $plan->monthly_price_key;
            $planID = $plan->id;
        } else if (str_ends_with($planString, 'annual')) {
            $plan = PaymentPlan::whereAnnualStripeString($planString)->first();
            $priceKey = $plan->annual_price_key;
            $planID = $plan->id;
        } else {
            abort(404);
        }
        $today = Carbon::now();
        $endOfMonth = $today->copy()->endOfMonth();
        // Calculate the number of remaining days in the month
        $remainingDays = $endOfMonth->diffInDays($today) + 1;
        // Get the monthly price of the plan
        $plan = $this->stripe->plans->retrieve($priceKey);
        $monthlyPrice = $plan->amount;
    
        // Calculate the prorated amount
        $dailyRate = $monthlyPrice / $today->daysInMonth;
        $proratedAmount = round($dailyRate * $remainingDays);
        // Create a Stripe customer if not already created
        if (!$user->stripe_id) {
            $customer = $this->stripe->customers->create([
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => ['user_id' => $user->id,'stripe_string' => $planString, 'plan_id' => $planID],
            ]);
            $user->stripe_id = $customer->id;
            $user->save();
        } else {
            $customer = $this->stripe->customers->retrieve($user->stripe_id);
        }
        // Create an invoice item for the prorated amount
        $invoiceItem = $this->stripe->invoiceItems->create([
            'customer' => $customer->id,
            'amount' => $proratedAmount,
            'currency' => 'usd',
            'description' => 'Prorated amount for remaining days of the month',
        ]);
        // Set the trial end to the end of the current month
        $trialEnd = $endOfMonth->timestamp;
        // Create the Stripe Checkout Session
        $session = Session::create([
            'payment_method_types' => ['card'],
            'customer' => $customer->id,
            'line_items' => [[
                'price' => $priceKey,
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'subscription_data' => [
                'billing_cycle_anchor' => $trialEnd,
                'proration_behavior' => 'create_prorations',
            ],
            'success_url' => route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe-checkout-error'),
        ]);
        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $customer = $this->stripe->customers->retrieve(auth()->user()->stripe_id);
        $checkoutSession = Auth::user()->stripe()->checkout->sessions->retrieve($request->get('session_id'));
        $session = [
            'date' => Carbon::createFromTimestamp($checkoutSession->created),
            'amount' => Cashier::formatAmount($checkoutSession->amount_total, $checkoutSession->currency)
        ];
        $expires_at = Carbon::now()->endOfMonth();
        if(str_ends_with(issetVal($customer->metadata->stripe_string),'annual')){
            $expires_at = Carbon::now()->addYears(1);
        }
        $subscriptionData = [
            'user_id' => auth()->user()->id,
            'plan_id' => issetVal($customer->metadata->plan_id),
            'stripe_string' => issetVal($customer->metadata->stripe_string),
            'mode' => $checkoutSession->mode,            
            'amount' => Cashier::formatAmount($checkoutSession->amount_total, $checkoutSession->currency),
            'email' => issetVal($checkoutSession->customer_details->email),
            'name' => issetVal($checkoutSession->customer_details->name),
            'phone' => issetVal($checkoutSession->customer_details->phone),
            'customer' => $checkoutSession->customer,
            'currency' => $checkoutSession->currency,
            'payment_status' => $checkoutSession->payment_status,
            'status' => $checkoutSession->status,
            // 'created_at' => Carbon::createFromTimestamp($checkoutSession->created),
            'expires_at' => $expires_at
            // 'expires_at' => Carbon::createFromTimestamp($checkoutSession->expires_at)
        ];
        
        // return Carbon::createFromTimestamp($checkoutSession->expires_at);
        // Create the subscription for the authenticated user
        Auth::user()->agencySubscriptions()->updateOrCreate(
            [
                'subscription_id' => $checkoutSession->subscription,
                'invoice' => $checkoutSession->invoice
            ],
            $subscriptionData
        );;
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
