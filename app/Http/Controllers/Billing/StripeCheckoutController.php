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

    private function createStripeCustomer($user, $planString, $planID, $coupon = null)
    {
        if (!$user->stripe_id) {
            $customer = $this->stripe->customers->create([
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => ['user_id' => $user->id, 'stripe_string' => $planString, 'plan_id' => $planID],
                // 'coupon' => $coupon ? $coupon->id : '',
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
        if (agencySubscriptionTime() <= 4) {
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->orWhere('annual_stripe_string', $planString)->first();
            $planID = $plan->id;
            $planName = $plan->title;
            $introPriceKey = $plan->trial_price_key;
            $priceKey = $plan->trial_price_key;
        } else if (str_ends_with($planString, 'monthly')) {
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
            $planID = $plan->id;
            $planName = $plan->title;
            $priceKey = $plan->monthly_price_key;
            $introPriceKey = $plan->trial_price_key;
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
        $discountAmount = (($bills['plan']->amount / 12) * 3);
        $discountPercentage = ($discountAmount / $bills['plan']->amount) * 100;

        $coupon = \Stripe\Coupon::create([
            'name' => '$1 for 3 months',
            'duration' => 'once',
            'percent_off' => round($discountPercentage, 4),
            'currency' => 'usd',
        ]);

        $customer = $this->createStripeCustomer($user, $planString, $planID, $coupon);

        $invoiceItem = \Stripe\InvoiceItem::create([
            'customer' => $customer->id,
            'amount' => $discountAmount,
            'currency' => 'usd',
            'description' => 'Introductory discount',
        ]);

        /**
         * Clear old invoice from stripe
         */
        $this->clearOldInvoiceItems($customer->id);

        /**
         * Create the Stripe Checkout Session
         * And redirect to stripe for payment
         */
        $endDate = Carbon::now()->addYear();
        $billingDate = $endDate->startOfMonth();

        $session = \Stripe\Checkout\Session::create([
            'discounts' => [['coupon' => $coupon->id]],
            'payment_method_types' => ['card'],
            'customer' => $customer->id,
            'line_items' => [
                [
                    'price' => $priceKey, // Regular price
                    'quantity' => 1,
                ],
            ],
            'mode' => 'subscription',
            'subscription_data' => [
                'billing_cycle_anchor' => $billingDate->timestamp,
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
    // public function create(string $planString)
    // {
    //     // try {
    //     /**
    //      * Authenticated User
    //      */
    //     $user = Auth::user();
    //     $agency = $user->agency;
    //     $currentDate = Carbon::now();

    //     /**
    //      * Check active subscription
    //      * Redirect user to 'Already Subscribed' page if subscription is available
    //      */
    //     $subscribed = $user->subscriptions()->where('agency_id', userAgency('id'))->active()->latest()->first();
    //     if ($subscribed) {
    //         $subscribedPlan = $this->getPaymentPlan($subscribed->name);
    //         return view('stripe.subscribed', compact('subscribedPlan'));
    //     }
    //     // dd($planString);
    //     /**
    //      * Initiating subscription
    //      * Setting required parameters for subscription
    //      */

    //     $planID = "";
    //     $planName = "";
    //     $priceKey = "";
    //     if (agencySubscriptionTime() <= 4) {
    //         $plan = PaymentPlan::whereMonthlyStripeString($planString)->orWhere('annual_stripe_string', $planString)->first();
    //         $planID = $plan->id;
    //         $planName = $plan->title;
    //         $introPriceKey = $plan->trial_price_key;
    //         $priceKey = $plan->trial_price_key;
    //     } else if (str_ends_with($planString, 'monthly')) {
    //         $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
    //         $planID = $plan->id;
    //         $planName = $plan->title;
    //         $priceKey = $plan->monthly_price_key;
    //         $introPriceKey = $plan->trial_price_key;
    //     } else if (str_ends_with($planString, 'annual')) {
    //         $plan = PaymentPlan::whereAnnualStripeString($planString)->first();
    //         $planID = $plan->id;
    //         $planName = $plan->title;
    //         $priceKey = $plan->annual_price_key;
    //         $introPriceKey = $plan->trial_price_key;
    //     } else {
    //         abort(404);
    //     }
    //     // dd($priceKey);
    //     /**
    //      * Get billing information with prorated amount
    //      */
    //     $bills = nextBill($currentDate, $planString, $priceKey);
    //     // dd($bills);
    //     /**
    //      * Create a Stripe customer if not already created
    //      */
    //     if (!$user->stripe_id) {
    //         $customer = $this->stripe->customers->create([
    //             'email' => $user->email,
    //             'name' => $user->name,
    //             'metadata' => ['user_id' => $user->id, 'stripe_string' => $planString, 'plan_id' => $planID],
    //         ]);
    //     } else {
    //         $customer = $this->stripe->customers->retrieve($user->stripe_id);
    //         $this->stripe->customers->update(
    //             $user->stripe_id,
    //             [
    //                 'metadata' => ['user_id' => $user->id, 'stripe_string' => $planString, 'plan_id' => $planID],
    //             ]
    //         );
    //     }

    //     /**
    //      * Clear old invoice from stripe
    //      */
    //     $this->clearOldInvoiceItems($customer->id);

    //     /**
    //      * Create an invoice item for the prorated amount
    //      */
    //     // dd($bills['next_bill_prorated_amount']);
    //     // $this->stripe->invoiceItems->create([
    //     //     'customer' => $customer->id,
    //     //     'amount' => $bills['next_bill_prorated_amount'],
    //     //     'currency' => 'usd',
    //     //     'description' => 'Prorated amount for remaining days of the month',
    //     //     'metadata' => ['stripe_string' => $planString, 'plan_id' => $planID]
    //     // ]);

    //     /**
    //      * Create the Stripe Checkout Session
    //      * And redirect to stripe for payment
    //      */
    //     // dd($bills); 
    //     // $schedule = SubscriptionSchedule::create([
    //     //     'customer' => $customer->id,
    //     //     'start_date' => time(), // Start immediately
    //     //     'phases' => [
    //     //         [
    //     //             'items' => [
    //     //                 [
    //     //                     'price' => $introPriceKey, // $1 for first 3 months
    //     //                     'quantity' => 1, // Specify the quantity if needed
    //     //                 ],
    //     //             ],
    //     //             'iterations' => 3, // 3 months at $1
    //     //         ],
    //     //         [
    //     //             'items' => [
    //     //                 [
    //     //                     'price' => $priceKey, // Regular price after 3 months
    //     //                     'quantity' => 1, // Same quantity for regular price phase
    //     //                 ],
    //     //             ],
    //     //             'iterations' => 9, // 9 months at regular price
    //     //         ],
    //     //     ],
    //     //     'end_behavior' => 'release', // End after 12 months
    //     // ]);

    //     $endDate = Carbon::now()->addYear();

    //     $session = Session::create([
    //         'payment_method_types' => ['card'],
    //         'customer' => $customer->id,
    //         'line_items' => [
    //             [
    //                 'price' => $priceKey,
    //                 'quantity' => 1,
    //             ],
    //         ],
    //         'mode' => 'subscription',
    //         'subscription_data' => [
    //             'items' => [
    //                 [
    //                     'price' => $priceKey, // The price of the plan
    //                     'quantity' => 1,      // Quantity of the subscription
    //                 ],
    //             ],
    //             'billing_cycle_anchor' => $bills['ends_at']->timestamp,
    //             'proration_behavior' => 'create_prorations',
    //         ],
    //         'success_url' => route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
    //         'cancel_url' => route('stripe-checkout-error', ["plan" => base64_encode(json_encode(['plan_id' => $planID, 'plan_name' => $planName, 'bill_amount' => $bills['next_bill_prorated_amount']]))]),
    //     ]);


    //     // $sessionID = $session->id;
    //     // $subscription = \Stripe\Subscription::retrieve($session->subscription);

    //     SubscriptionSchedule::create([
    //         'customer' => $customer->id,
    //         'start_date' => time(), // Start immediately
    //         'phases' => [
    //             [
    //                 'items' => [
    //                     [
    //                         'price' => $introPriceKey, // $1/month price ID
    //                         'quantity' => 1,
    //                     ],
    //                 ],
    //                 'iterations' => 3, // 3 months
    //             ],
    //             [
    //                 'items' => [
    //                     [
    //                         'price' => $priceKey, // Yearly price ID
    //                         'quantity' => 1,
    //                     ],
    //                 ],
    //                 'iterations' => 1, // 1 iteration for a yearly subscription
    //             ],
    //         ],
    //         'end_behavior' => 'release', // After the schedule ends, release the subscription.
    //     ]);
    //     // dd($session);
    //     return redirect($session->url);
    //     // } catch (Exception $e) {
    //     //     dd($e->getMessage(), $e->getLine());
    //     //     return view('stripe.error');
    //     // }
    // }
    // public function create(string $planString)
    // {
    //     // try {
    //     /**
    //      * Authenticated User
    //      */
    //     $user = Auth::user();
    //     $agency = $user->agency;

    //     /**
    //      * Check if the user already has an active subscription
    //      */
    //     $subscribed = $user->subscriptions()->where('agency_id', userAgency('id'))->active()->latest()->first();
    //     if ($subscribed) {
    //         $subscribedPlan = $this->getPaymentPlan($subscribed->name);
    //         return view('stripe.subscribed', compact('subscribedPlan'));
    //     }

    //     // Pricing keys
    //     $introPriceKey = 'price_1QN90oKxjqwIuBDwXZWeMb4p'; // Replace with your $1 price ID
    //     $regularPriceKey = 'price_1QNTYGKxjqwIuBDwC7EOPk2w'; // Replace with your regular price ID

    //     // Create a Stripe Customer if not already created
    //     if (!$user->stripe_id) {
    //         $customer = $this->stripe->customers->create([
    //             'email' => $user->email,
    //             'name' => $user->name,
    //             'metadata' => ['user_id' => $user->id, 'plan_string' => $planString],
    //         ]);
    //     } else {
    //         $customer = $this->stripe->customers->retrieve($user->stripe_id);
    //         $this->stripe->customers->update(
    //             $user->stripe_id,
    //             [
    //                 'metadata' => ['user_id' => $user->id, 'plan_string' => $planString],
    //             ]
    //         );
    //     }

    //     /**
    //      * Create a Subscription Schedule
    //      */
    //     $schedule = SubscriptionSchedule::create([
    //         'customer' => $customer->id,
    //         'start_date' => time(), // Start immediately
    //         'phases' => [
    //             [
    //                 'items' => [
    //                     [
    //                         'price' => $introPriceKey, // $1 price ID
    //                         'quantity' => 1,
    //                     ],
    //                 ],
    //                 'iterations' => 3, // 3 months
    //             ],
    //             [
    //                 'items' => [
    //                     [
    //                         'price' => $regularPriceKey, // Regular price ID
    //                         'quantity' => 1,
    //                     ],
    //                 ],
    //                 'iterations' => 9, // Remaining 9 months
    //             ],
    //         ],
    //         'end_behavior' => 'release', // After 12 months, release subscription
    //     ]);

    //     // Redirect the user to the Stripe-hosted Checkout page
    //     return redirect()->away($schedule->url);
    //     // } catch (\Exception $e) {
    //     //     return view('stripe.error', ['error' => $e->getMessage()]);
    //     // }
    // }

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
