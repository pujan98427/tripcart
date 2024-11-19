<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\PaymentPlan;
use App\Services\PaymentGateway\PaymentMailService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Cashier\Cashier;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeCheckoutController extends Controller
{
    protected $stripe;
    /**
     * Set the stripe key details.
     */
    public function __construct(private readonly PaymentMailService $paymentMailService)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $this->stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
    }

    /**
     * Create the strip payment entry for the agency.
     *
     * @param  string  $planString //the plan information string retrieved from stripe plan
     * @return redirect to the stripe success page
     */
    public function create(string $planString)
    {
        try {
            /**
             * Authenticated User
             */
            $user = Auth::user();
            $agency = $user->agency;
            $currentDate = Carbon::now();

            /**
             * Check active subscription
             * Redirect user to 'Already Subscribed' page if subscription is available
             */
            $subscribed = $user->subscriptions()->where('agency_id', userAgency('id'))->active()->latest()->first();
            if ($subscribed) {
                $subscribedPlan = $this->getPaymentPlan($subscribed->name);
                return view('stripe.subscribed', compact('subscribedPlan'));
            }

            /**
             * Initiating subscription
             * Setting required parameters for subscription
             */
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
            $planID = $plan->id;
            $planName = $plan->title;
            $priceKey = "";
            if (agencySubscriptionTime() < 3) {
                $priceKey = $plan->min_price_key;
            } else if (str_ends_with($planString, 'monthly')) {
                $priceKey = $plan->monthly_price_key;
            } else if (str_ends_with($planString, 'annual')) {
                $priceKey = $plan->annual_price_key;
            } else {
                abort(404);
            }

            /**
             * Get billing information with prorated amount
             */
            $bills = nextBill($currentDate, $planString, $priceKey);

            /**
             * Create a Stripe customer if not already created
             */
            if (!$user->stripe_id) {
                $customer = $this->stripe->customers->create([
                    'email' => $user->email,
                    'name' => $user->name,
                    'metadata' => ['user_id' => $user->id, 'stripe_string' => $planString, 'plan_id' => $planID],
                ]);
            } else {
                $customer = $this->stripe->customers->retrieve($user->stripe_id);
                $this->stripe->customers->update(
                    $user->stripe_id,
                    [
                        'metadata' => ['user_id' => $user->id, 'stripe_string' => $planString, 'plan_id' => $planID],
                    ]
                );
            }

            /**
             * Clear old invoice from stripe
             */
            $this->clearOldInvoiceItems($customer->id);

            /**
             * Create an invoice item for the prorated amount
             */
            $invoiceItem = $this->stripe->invoiceItems->create([
                'customer' => $customer->id,
                'amount' => $bills['next_bill_prorated_amount'],
                'currency' => 'usd',
                'description' => 'Prorated amount for remaining days of the month',
                'metadata' => ['stripe_string' => $planString, 'plan_id' => $planID]
            ]);

            /**
             * Create the Stripe Checkout Session
             * And redirect to stripe for payment
             */
            $session = Session::create([
                'payment_method_types' => ['card'],
                'customer' => $customer->id,
                'line_items' => [
                    [
                        'price' => $priceKey,
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'subscription',
                'subscription_data' => [
                    'billing_cycle_anchor' => $bills['ends_at']->timestamp,
                    'proration_behavior' => 'create_prorations',
                ],
                'success_url' => route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe-checkout-error', ["plan" => base64_encode(json_encode(['plan_id' => $planID, 'plan_name' => $planName, 'bill_amount' => $bills['next_bill_prorated_amount']]))]),
            ]);
            return redirect($session->url);
        } catch (Exception $e) {
            dd($e->getMessage(), $e->getLine());
            return view('stripe.error');
        }
    }

    /**
     * Return the success page after the payment is successful.
     */
    public function success(Request $request)
    {
        $checkoutSession = Auth::user()->stripe()->checkout->sessions->retrieve($request->get('session_id'));
        $customerID = $checkoutSession->customer;
        $customer = $this->stripe->customers->retrieve($customerID);
        $session = [
            'date' => Carbon::createFromTimestamp($checkoutSession->created),
            'amount' => Cashier::formatAmount($checkoutSession->amount_total, $checkoutSession->currency)
        ];
        $expires_at = Carbon::now()->endOfMonth();
        if (str_ends_with(issetVal($customer->metadata->stripe_string), 'annual')) {
            $expires_at = Carbon::now()->endOfYear();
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
            'expires_at' => $expires_at
        ];

        // Create the subscription for the authenticated user
        $subscription  = Auth::user()->agencySubscriptions()->updateOrCreate(
            [
                'subscription_id' => $checkoutSession->subscription,
                'invoice' => $checkoutSession->invoice
            ],
            $subscriptionData
        );;

        $user = Auth::user();
        $user->stripe_id = $customerID;
        $user->save();
        // Send email notification
        $this->paymentMailService->subscriptionNotification($subscription);
        return view('stripe.success', compact('session'));
    }

    public function error()
    {
        $this->paymentMailService->subscriptionFailedNotification();
        return view('stripe.error');
    }

    public function cancel()
    {
        $subscribed = Auth::user()->subscriptions()->where('agency_id', userAgency('id'))->active()->latest()->first();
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

    public function clearOldInvoiceItems($customerID)
    {
        collect($this->stripe->invoiceItems->all(['customer' => $customerID]))->where('subscription', null)->each(function ($invoiceItem) {
            try {
                $this->stripe->invoiceItems->delete($invoiceItem->id);
            } catch (\Exception $e) {
            }
        });
    }
}
