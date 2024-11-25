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
use Stripe\Subscription;
use Stripe\SubscriptionSchedule;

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

    private function createStripeCustomer($user, $planString, $planID)
    {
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
        return $customer;
    }

    /**
     * Create the strip payment entry for the agency.
     *
     * @param  string  $planString //the plan information string retrieved from stripe plan
     * @return redirect to the stripe success page
     */
    public function create(string $planString)
    {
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
        $planID = "";
        $planName = "";
        $priceKey = "";

        if (str_ends_with($planString, 'monthly')) {
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
            $planID = $plan->id;
            $planName = $plan->title;
            $priceKey = $plan->monthly_price_key;
        } else if (str_ends_with($planString, 'annual')) {
            $plan = PaymentPlan::whereAnnualStripeString($planString)->first();
            $planID = $plan->id;
            $planName = $plan->title;
            $priceKey = $plan->annual_price_key;
        } else {
            abort(404);
        }

        // $k1 = "price_1QNvTHKxjqwIuBDwYum3ezea";
        // $k2 = "price_1QNvTXKxjqwIuBDwuQUJDhLX";
        // $k3 = "price_1QNvThKxjqwIuBDw1YA94cqc";
        // $k4 = "price_1QNvTrKxjqwIuBDwbInrfswH";

        /**
         * Get billing information with prorated amount
         */
        $bills = nextBill($currentDate, $planString, $priceKey);
        // dd($bills);
        /**
         * Create a Stripe customer if not already created
         */
        $customer = $this->createStripeCustomer($user, $planString, $planID);

        /**
         * Generate new Invoice Item for prorated amount
         * And clear old invoice from stripe
         */
        $discount = [];
        if (agencySubscriptionTime() <= 3) {
            if (str_ends_with($planString, 'annual')) {
                $planAmount = $bills['plan']->amount;
                $discountAmount = (($planAmount / 12) * 3);
                $discountPercentage = ($discountAmount / $planAmount) * 100;

                $coupon = \Stripe\Coupon::create([
                    'name' => '$1 for first 3 months',
                    'duration' => 'once',
                    'percent_off' => round($discountPercentage, 2),
                    'currency' => 'usd',
                ]);

                $discount = ['discounts' => [['coupon' => $coupon->id]]];
            } else if (str_ends_with($planString, 'monthly')) {
                $priceKey = $plan->trial_price_key;
            }
        }

        /**
         * Create the Stripe Checkout Session
         * And redirect to stripe for payment
         */
        $billing_cycle_anchor = $bills['ends_at']->timestamp;

        $session = Session::create([
            ...$discount,
            'payment_method_types' => ['card'],
            'customer' => $customer->id,
            'line_items' => [
                [
                    'price' => $priceKey,
                    'quantity' => 1,
                ]
            ],
            'mode' => 'subscription',
            'subscription_data' => [
                'billing_cycle_anchor' => $billing_cycle_anchor,
                'proration_behavior' => 'create_prorations',
            ],
            'success_url' => route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe-checkout-error', ["plan" => base64_encode(json_encode(['plan_id' => $planID, 'plan_name' => $planName]))]),
        ]);
        return redirect($session->url);
    }


    public function createWorking(string $planString)
    {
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
        $planID = "";
        $planName = "";
        $priceKey = "";
        // if (agencySubscriptionTime() <= 4) {
        //     $plan = PaymentPlan::whereMonthlyStripeString($planString)->orWhere('annual_stripe_string', $planString)->first();
        //     $planID = $plan->id;
        //     $planName = $plan->title;
        //     $introPriceKey = $plan->trial_price_key;
        //     $priceKey = $plan->trial_price_key;
        // } else 
        // dd(agencySubscriptionTime());
        if (str_ends_with($planString, 'monthly')) {
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
            $planID = $plan->id;
            $planName = $plan->title;
            $priceKey = $plan->monthly_price_key;
            $introPriceKey = $plan->trial_price_key;
            (agencySubscriptionTime() <= 3) ? $priceKey = $introPriceKey : $priceKey = $priceKey;
        } else if (str_ends_with($planString, 'annual')) {
            $plan = PaymentPlan::whereAnnualStripeString($planString)->first();
            $planID = $plan->id;
            $planName = $plan->title;
            $priceKey = $plan->annual_price_key;
            $introPriceKey = $plan->trial_price_key;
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
        $coupon = null;
        $discountAmount = null;
        $discount = [];

        $customer = $this->createStripeCustomer($user, $planString, $planID, $coupon);

        if (agencySubscriptionTime() <= 3 and str_ends_with($planString, 'annual')) {
            $discountAmount = (($bills['plan']->amount / 12) * 3) + 3;
            $discountPercentage = ($discountAmount / $bills['plan']->amount) * 100;

            $coupon = \Stripe\Coupon::create([
                'name' => '$1 for first 3 months',
                'duration' => 'once',
                'percent_off' => round($discountPercentage, 2),
                'currency' => 'usd',
            ]);

            $discount = ['discounts' => [['coupon' => $coupon->id]]];
        }

        /**
         * Generate new Invoice Item for prorated amount
         * And clear old invoice from stripe
         */
        $invoiceItem = $this->stripe->invoiceItems->create([
            'customer' => $customer->id,
            'amount' => $bills['next_bill_prorated_amount'],
            'currency' => 'usd',
            'description' => 'Prorated amount for remaining days of the month',
            'metadata' => ['stripe_string' => $planString, 'plan_id' => $planID]
        ]);

        $this->clearOldInvoiceItems($customer->id);

        /**
         * Create the Stripe Checkout Session
         * And redirect to stripe for payment
         */
        $session = \Stripe\Checkout\Session::create([
            ...$discount,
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
            'cancel_url' => route('stripe-checkout-error', [
                "plan" => base64_encode(json_encode([
                    'plan_id' => $planID,
                    'plan_name' => $planName,
                    'bill_amount' => $bills['next_bill_prorated_amount']
                ]))
            ]),
        ]);
        return redirect($session->url);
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

        $subscription = \Stripe\Subscription::retrieve($checkoutSession->subscription);
        $expires_at = Carbon::createFromTimestamp($subscription->billing_cycle_anchor);
        // $expires_at = $date->subDay();

        // $expires_at = Carbon::now()->endOfMonth();
        // if (str_ends_with(issetVal($customer->metadata->stripe_string), 'annual')) {
        //     $expires_at = Carbon::now()->endOfYear();
        // }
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
