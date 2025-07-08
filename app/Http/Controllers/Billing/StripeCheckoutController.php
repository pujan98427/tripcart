<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\PaymentPlan;
use App\Response\ApiResponse;
use App\Services\PaymentGateway\PaymentMailService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Cashier;
use Stripe\Stripe;
use Stripe\Subscription;

class StripeCheckoutController extends Controller
{
    protected $stripe;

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

    public function create(string $planString)
    {
        $agency = userAgency();
        $user = $agency->user ?? Auth::user();
        $subscribed = $agency->subscriptions()->latest()->first();
        $plan = PaymentPlan::where('monthly_stripe_string', $planString)
            ->orWhere('annual_stripe_string', $planString)
            ->firstOrFail();

        $subscriptionPlan = $this->getSubscriptionPlan($planString);
        $priceKey = $subscriptionPlan['priceKey'];
        $billingCycleAnchor = $subscriptionPlan['billingCycleAnchor'];

        $customer = $this->getStripeCustomer($user, $planString, $plan->id);
        $this->stripe->customers->update($customer->id, [
            'email' => $user->email,
        ]);
        // Check if user has an active subscription
        if ($subscribed && $subscribed->subscription_id) {
            try {
                $stripeSub = \Stripe\Subscription::retrieve($subscribed->subscription_id);
                if($stripeSub->status === 'active' && $stripeSub->items->data[0]->price->id == $priceKey){
                    $subscribed->update(['expires_at' => date('Y-m-d H:i:s', $stripeSub->current_period_end)]);
                    return redirect(route('stripe-checkout-success') . '?subscription_id=' . $stripeSub->id);
                }
                // Check if the subscription is active and the price is different
                if ($stripeSub->status === 'active' && $stripeSub->items->data[0]->price->id !== $priceKey) {
                    // Update the subscription with the new price and proration behavior
                    $updatedStripeSub = \Stripe\Subscription::update($stripeSub->id, [
                        'items' => [[
                            'id' => $stripeSub->items->data[0]->id,
                            'price' => $priceKey, // New price for Accelerate plan
                        ]],
                        'proration_behavior' => 'create_prorations',  // Enable proration
                        'billing_cycle_anchor' => 'now',  // Restart the billing cycle immediately
                        'cancel_at_period_end' => false,  // Don't cancel at the end of the current period
                    ]);

                    // Update the subscription expiration date with the new period end
                    $subscribed->update(['expires_at' => date('Y-m-d H:i:s', $updatedStripeSub->current_period_end)]);

                    // Redirect to the success route
                    return redirect(route('stripe-checkout-success') . '?subscription_id=' . $updatedStripeSub->id);
                }
            } catch (\Exception $e) {
                \Log::error('Stripe proration error: ' . $e->getMessage());
            }
        }
        // Check if user has an active subscription
        if ($subscribed && $subscribed->subscription_id) {
            try {
                $stripeSub = \Stripe\Subscription::retrieve($subscribed->subscription_id);
                if ($stripeSub->status === 'active' && $stripeSub->items->data[0]->price->id == $priceKey) {
                    $subscribed->update(['expires_at' => date('Y-m-d H:i:s', $stripeSub->current_period_end)]);
                    return redirect(route('stripe-checkout-success') . '?subscription_id=' . $stripeSub->id);
                }
                // Check if the subscription is active and the price is different
                if ($stripeSub->status === 'active' && $stripeSub->items->data[0]->price->id !== $priceKey) {
                    // Update the subscription with the new price and proration behavior
                    $updatedStripeSub = \Stripe\Subscription::update($stripeSub->id, [
                        'items' => [[
                            'id' => $stripeSub->items->data[0]->id,
                            'price' => $priceKey, // New price for Accelerate plan
                        ]],
                        'proration_behavior' => 'create_prorations',  // Enable proration
                        'billing_cycle_anchor' => 'now',  // Restart the billing cycle immediately
                        'cancel_at_period_end' => false,  // Don't cancel at the end of the current period
                    ]);

                    // Update the subscription expiration date with the new period end
                    $subscribed->update(['expires_at' => date('Y-m-d H:i:s', $updatedStripeSub->current_period_end)]);

                    // Redirect to the success route
                    return redirect(route('stripe-checkout-success') . '?subscription_id=' . $updatedStripeSub->id);
                }
            } catch (\Exception $e) {
                \Log::error('Stripe proration error: ' . $e->getMessage());
            }
        }

        // If no active subscription, create a new subscription session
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
            'success_url' => route('stripe-checkout-success') . '?session_id={CHECKOUT_SESSION_ID}&billing_cycle_anchor=' . $billingCycleAnchor,
            'cancel_url' => route('stripe-checkout-error', $encodedPlan) . '?session_id={CHECKOUT_SESSION_ID}',
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id') ?? optional(Auth::user()->stripe()->checkout->sessions->all(['limit' => 1])->data[0])->id;
        $checkoutSession = Auth::user()->stripe()->checkout->sessions->retrieve($sessionId);
        $customerID = $checkoutSession->customer;
        $customer = $this->stripe->customers->retrieve($customerID);
        $plan = PaymentPlan::find($customer->metadata->plan_id);

        // Get the customer's latest invoice
        $invoices = $this->stripe->invoices->all(['customer' => $customerID, 'limit' => 1]);
        $latestInvoice = $invoices->data[0];
        $session = [
            'date' => Carbon::createFromTimestamp($checkoutSession->created),
            'amount' => Cashier::formatAmount($latestInvoice->amount_paid, $latestInvoice->currency),
            'plan_id' => sha1(auth()->user()->agency_id),
            'plan_name' => $plan->title . ' - ' . (str_contains($customer->metadata->stripe_string, 'monthly') ? 'Monthly' : 'Annual'),
        ];
        // Refined subscription and expiration retrieval logic
        $subscriptionId = $request->get('subscription_id') ?? $checkoutSession->subscription;
        $subscription = Subscription::retrieve($subscriptionId);

        // Try to get expires_at from current_period_end, fallback to billing_cycle_anchor if provided
        $expires_at = null;
        if (!empty($subscription->current_period_end)) {
            $expires_at = Carbon::createFromTimestamp($subscription->current_period_end);
        } elseif ($request->filled('billing_cycle_anchor')) {
            $expires_at = Carbon::createFromTimestamp($request->get('billing_cycle_anchor'));
        }

        // As a last resort, try to get from the first subscription item if available
        if (!$expires_at && !empty($subscription->items->data)) {
            $firstItem = collect($subscription->items->data)->first();
            if (!empty($firstItem->current_period_end)) {
                $expires_at = Carbon::createFromTimestamp($firstItem->current_period_end);
            }
        }
        // Store the subscription data in your database
        $subscriptionData = [
            'user_id' => auth()->user()->id,
            'plan_id' => issetVal($customer->metadata->plan_id),
            'stripe_string' => issetVal($customer->metadata->stripe_string),
            'mode' => $checkoutSession->mode,
            'amount' => Cashier::formatAmount($latestInvoice->amount_paid, $latestInvoice->currency),
            'email' => issetVal($checkoutSession->customer_details->email),
            'name' => issetVal($checkoutSession->customer_details->name),
            'phone' => issetVal($checkoutSession->customer_details->phone),
            'customer' => $checkoutSession->customer,
            'currency' => $checkoutSession->currency,
            'payment_status' => $checkoutSession->payment_status,
            'status' => $checkoutSession->status,
            'expires_at' => $expires_at
        ];
        // Update or create the subscription record in your database
        $subscription = Auth::user()->agencySubscriptions()->updateOrCreate(
            [
                'subscription_id' => $checkoutSession->subscription,
                'invoice' => $latestInvoice->id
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

        $agency = Agency::find($user->agency_id);
        if ($agency && $agency->trial_ends_at && Carbon::parse($agency->trial_ends_at)->gt(now())) {
            $agency->update([
                'trial_ends_at' => now()
            ]);
        }
        // Send subscription success email notification
        $this->paymentMailService->subscriptionNotification($subscription);

        // Return success view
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


    public function updateSubscription(Request $request)
    {
        try {
            DB::beginTransaction();
            $agency = userAgency();
            $planString = $request['value'];
            $subscriptionPlan = $this->getSubscriptionPlan($planString);
            $priceKey = $subscriptionPlan['priceKey'];

            $subscription = $agency->subscriptions()->latest()->first();

            $stripeSubscription = $this->stripe->subscriptions->retrieve($subscription->subscription_id);
            $stripeCustomer = $this->stripe->customers->retrieve($stripeSubscription->customer);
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
                    'billing_cycle_anchor' => 'now'
                ]
            );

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
                    'payment_status' => $stripeSubscription->status == 'active' ? 'paid' : $stripeSubscription->status,
                    'status' => $stripeSubscription->status == 'active' ? 'complete' : $stripeSubscription->status,
                    'expires_at' => Carbon::createFromTimestamp($stripeSubscription->current_period_end)
                ]
            );
            DB::commit();
            return ApiResponse::success([], 'Subscription updated successfully', 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], 'Failed to update subscription: ' . $e->getMessage(), 500);
        }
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

            $stripeSubscription = Subscription::update($subscriptionId, [
                'cancel_at_period_end' => $cancelStatus,
            ]);

            $subscription->is_canceled = $cancelStatus;
            $subscription->save();

            $message = $cancelStatus ? 'Subscription canceled successfully.' : 'Subscription restored.';
            return ApiResponse::success([], $message, 200);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'Failed to cancel subscription: ' . $e->getMessage(), 500);
        }
    }
}
