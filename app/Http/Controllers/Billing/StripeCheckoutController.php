<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentPlan;
use App\Response\ApiResponse;
use App\Services\PaymentGateway\PaymentMailService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Cashier\Cashier;
use Spatie\FlareClient\Api;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Subscription;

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

    private function getStripeCustomer($user, $planString, $planID)
    {
        if (!$user->stripe_id) {
            $customer = $this->stripe->customers->create([
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => ['user_id' => $user->id, 'stripe_string' => $planString, 'plan_id' => $planID],
            ]);
            $user->stripe_id = $customer->id;
            $user->save();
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

    private function getSubscriptionPlan($planString)
    {
        if (str_ends_with($planString, 'monthly')) {
            $plan = PaymentPlan::whereMonthlyStripeString($planString)->first();
            $priceKey = $plan->monthly_price_key;
            $billingCycleAnchor = Carbon::now()->addMonth()->timestamp;
        } else if (str_ends_with($planString, 'annual')) {
            $plan = PaymentPlan::whereAnnualStripeString($planString)->first();
            $priceKey = $plan->annual_price_key;
            $billingCycleAnchor = Carbon::now()->addYear()->timestamp;
        } else {
            abort(404);
        }
        return [
            'plan' => $plan,
            'priceKey' => $priceKey,
            'billingCycleAnchor' => $billingCycleAnchor,
        ];
    }

    /**
     * Create the strip payment entry for the agency.
     *
     * @param  string  $planString //the plan information string retrieved from stripe plan
     * @return redirect to the stripe success page
     */
    // public function create(string $planString)
    // {
    //     /**
    //      * Authenticated User
    //      */
    //     $agency = userAgency();
    //     $user = $agency->user ?? Auth::user();

    //     /**
    //      * Check active subscription
    //      * Redirect user to 'Already Subscribed' page if subscription is available
    //      */
    //     $subscribed = $agency->subscriptions()->latest()->first();
    //     if ($subscribed) {
    //         $expiresAt = $subscribed->expires_at;

    //         $subscribedPlan = $this->getSubscriptionPlan($subscribed->stripe_string);
    //         if ($subscribed and ($subscribed->stripe_string == $planString)) {
    //             return view('stripe.subscribed', compact('subscribedPlan'));
    //         }

    //         dd($subscribedPlan, $subscribed);
    //     }
    // }
    public function create(string $planString)
    {
        $agency = userAgency();
        $user = $agency->user ?? Auth::user();

        $subscribed = $agency->subscriptions()->latest()->first();

        $plan = PaymentPlan::where('monthly_stripe_string', $planString)
            ->orWhere('annual_stripe_string', $planString)
            ->firstOrFail();

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $subscriptionPlan = $this->getSubscriptionPlan($planString);
        $priceKey = $subscriptionPlan['priceKey'];
        $billingCycleAnchor = $subscriptionPlan['billingCycleAnchor'];

        // 1. Already subscribed and active to same plan
        if (
            $subscribed &&
            !Carbon::parse($subscribed->expires_at)->isPast() &&
            $subscribed->plan->id === $plan->id
        ) {
            $subscribedPlan = $this->getPaymentPlan($subscribed->stripe_string);
            return view('stripe.subscribed', compact('subscribedPlan'));
        }

        // 2. Try renewal if expired but Stripe subscription exists
        if ($subscribed && $subscribed->subscription_id) {
            try {
                $stripeSub = \Stripe\Subscription::retrieve($subscribed->subscription_id);
                if ($stripeSub->plan->id === $priceKey && !Carbon::parse($subscribed->expires_at)->isPast()) {
                    \Stripe\Subscription::update($stripeSub->id, [
                        'items' => [[
                            'id' => $stripeSub->items->data[0]->id,
                            'price' => $priceKey,
                        ]],
                        'proration_behavior' => 'create_prorations',
                        'billing_cycle_anchor' => 'now',
                    ]);
                    $newExpiresAt = str_contains($subscribed->stripe_string, 'monthly') 
                        ? Carbon::now()->addMonth() 
                        : Carbon::now()->addYear();
                    $subscribed->update(['expires_at' => $newExpiresAt]);
                    return route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}';
                }
                // Reactivate if needed
                if ($stripeSub->cancel_at_period_end) {
                    \Stripe\Subscription::update($stripeSub->id, [
                        'cancel_at_period_end' => false
                    ]);
                }

                // Check if customer has a saved payment method
                $stripeCustomer = \Stripe\Customer::retrieve($stripeSub->customer);
                $hasPaymentMethod = $stripeCustomer->invoice_settings->default_payment_method;

                if ($hasPaymentMethod) {
                    // Update existing subscription
                    \Stripe\Subscription::update($stripeSub->id, [
                        'items' => [[
                            'id' => $stripeSub->items->data[0]->id,
                            'price' => $priceKey,
                        ]],
                        'proration_behavior' => 'create_prorations',
                        'billing_cycle_anchor' => 'now',
                    ]);

                    // Optionally update your DB: $subscribed->update([...])
                    return redirect()->route('stripe-checkout-success');
                } else {
                    // No card on file — cancel old subscription to avoid duplicates
                    $stripeSub->cancel();
                }
            } catch (\Exception $e) {
                \Log::error('Stripe renewal error: ' . $e->getMessage());
                // Proceed to Stripe Checkout
            }
        }

        // 3. Create new subscription via Stripe Checkout
        $customer = $this->getStripeCustomer($user, $planString, $plan->id);

        $encodedPlan = base64_encode(json_encode([
            'plan_id' => $plan->id,
            'plan_name' => $plan->title,
            'proration_behavior' => 'create_prorations'
        ]));

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'customer' => $customer->id,
            'line_items' => [[
                'price' => $priceKey,
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'allow_promotion_codes' => true,
            'subscription_data' => [
                'proration_behavior' => 'create_prorations',
                'billing_cycle_anchor' => $billingCycleAnchor,
            ],
            'success_url' => route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe-checkout-error', $encodedPlan) . '?session_id={CHECKOUT_SESSION_ID}',
        ]);

        return redirect($session->url);
    }


    public function updateSubscription(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();
            $agency = userAgency();
            $planString = $request['value'];
            $subscriptionPlan = $this->getSubscriptionPlan($planString);
            $priceKey = $subscriptionPlan['priceKey'];
            // dd($priceKey);

            $subscription = $agency->subscriptions()->latest()->first();

            Stripe::setApiKey(env('STRIPE_SECRET'));
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

            $stripeSubscription = $stripe->subscriptions->retrieve($subscription->subscription_id);
            $stripeCustomer = $stripe->customers->retrieve($stripeSubscription->customer);
            $updateSubscription = \Stripe\Subscription::update(
                $stripeSubscription->id,
                [
                    'items' => [
                        [
                            'id' => $stripeSubscription->items->data[0]->id,
                            'price' => $priceKey,
                        ],
                    ],
                    'proration_behavior' => 'create_prorations',
                    'billing_cycle_anchor' => 'now' //[unchanged,now]
                ]
            );
            // Update the local subscription record with the new price key
            Auth::user()->agencySubscriptions()->create(
                [
                    'subscription_id' => $stripeSubscription->id,
                    'invoice' => $stripeSubscription->latest_invoice,                
                    'user_id' => auth()->user()->id,
                    'plan_id' => $subscriptionPlan['plan']->id,
                    'stripe_string' => $planString,
                    'mode' => 'plan-change',
                    'amount' => Cashier::formatAmount($stripeSubscription->items->data[0]->price->unit_amount, $stripeSubscription->currency),
                    'email' => $stripeCustomer->email ?? $subscription->email,
                    'name' => $stripeCustomer->name ?? $subscription->name,
                    'phone' => $stripeCustomer->phone ?? $subscription->phone,
                    'customer' => $stripeSubscription->customer,
                    'currency' => $stripeSubscription->currency,
                    'payment_status' => $stripeSubscription->status=='active'?'paid':$stripeSubscription->status,
                    'status' => $stripeSubscription->status=='active'?'complete':$stripeSubscription->status,
                    'expires_at' => date("Y-m-d H:i:s", $stripeSubscription->current_period_end),
                ]
            );
            DB::commit();
            return ApiResponse::success([], 'Subscription updated successfully', 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], 'Failed to cancel subscription: ' . $e->getMessage(), 500);
        }
    }

    public function updateSubscriptionOld(Request $request)
    {
        // dd($request->all());
        try {
            $agency = userAgency();
            $planString = $request['value'];

            $subscriptionPlan = $this->getSubscriptionPlan($planString);
            $priceKey = $subscriptionPlan['priceKey'];

            $subscription = $agency->subscriptions()->latest()->first();

            Stripe::setApiKey(env('STRIPE_SECRET'));
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

            $stripeSubscription = $stripe->subscriptions->retrieve($subscription->subscription_id);
            $updateSubscription = \Stripe\Subscription::update(
                $stripeSubscription->id,
                [
                    'items' => [
                        [
                            'id' => $stripeSubscription->items->data[0]->id,
                            'price' => $priceKey,
                        ],
                    ],
                    'proration_behavior' => 'create_prorations',
                    'billing_cycle_anchor' => 'now',
                ]
            );

            // Update the local subscription record with the new price key
            $subscription->update([
                'subscription_id' => $stripeSubscription->id,
                'stripe_string' => $planString,
            ]);

            return ApiResponse::success([], 'Subscription updated successfully', 200);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to cancel subscription: ' . $e->getMessage(), 500);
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
        $plan = PaymentPlan::find($customer->metadata->plan_id);

        $session = [
            'date' => Carbon::createFromTimestamp($checkoutSession->created),
            'amount' => Cashier::formatAmount($checkoutSession->amount_total, $checkoutSession->currency),
            'plan_id' => sha1(auth()->user()->agency_id),
            'plan_name' => $plan->title . ' - ' . (str_contains($customer->metadata->stripe_string, 'monthly') ? 'Monthly' : 'Annual'),
        ];

        $subscription = Subscription::retrieve($checkoutSession->subscription);
        $expires_at = Carbon::createFromTimestamp($subscription->current_period_end);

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
        );

        $user = Auth::user();
        $user->stripe_id = $customerID;
        $user->save();
        $pro_plan = PaymentPlan::where('title', 'Scale')->first();
        if ($subscriptionData['plan_id'] != $pro_plan->id) {
            $user->agency->feature()->updateOrCreate(
                [
                    'agency_id' => $user->agency->id
                ],
                [
                    'is_white_label_enabled' => false,
                    'user_id' => $user->id
                ]
            );
        }
        // Send email notification
        $this->paymentMailService->subscriptionNotification($subscription);
        return view('stripe.success', compact('session'));
    }

    public function error($plan = null)
    {
        if (request()->has('session_id')) {
            $checkoutSession = Auth::user()->stripe()->checkout->sessions->retrieve(request('session_id'));
            $amount = Cashier::formatAmount($checkoutSession->amount_total, $checkoutSession->currency);
            $this->paymentMailService->subscriptionFailedNotification($plan, $amount);
        }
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

    public function cancelSubscription(Request $request)
    {
        $request->validate([
            'cancel' => 'required|boolean',
        ]);
        try {
            $cancelStatus = $request->cancel;
            $agency = userAgency();
            $subscription = $agency->subscriptions()->latest()->first();
            $subscriptionId = $subscription->subscription_id;

            Stripe::setApiKey(env('STRIPE_SECRET'));

            /**
             * Cancel the subscription at the end of the current period
             */
            $stripeSubscription = Subscription::update($subscriptionId, [
                'cancel_at_period_end' => $cancelStatus,
            ]);

            $subscription->is_canceled = $cancelStatus;
            $subscription->save();

            $message = '';
            if ($cancelStatus) {
                $message = 'Subscription canceled successfully.';
            } else {
                $message = 'Subscription restored.';
            }
            return ApiResponse::success([], $message, 200);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to cancel subscription: ' . $e->getMessage(), 500);
        }
    }
}
