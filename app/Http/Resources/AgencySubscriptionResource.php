<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Laravel\Cashier\Cashier;
use Stripe\Stripe;
use Stripe\Subscription;

class AgencySubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $expirationDate = Carbon::parse($this->expires_at);

        $daysRemaining = $this->getDaysRemaining($expirationDate);

        $priceKey = $this->determinePriceKey();

        $bill = $this->nextBill($priceKey, $this->expires_at);

        $features = $this->extractFeatures();

        $subscriptionType = str_contains($this->stripe_string, 'monthly') ? 'Monthly' : 'Annual';
        $subscription_remaining_milliseconds = null;
        $subscription_ends_time = null;
        if (!$expirationDate->isPast() && $daysRemaining <= 1) {
            $subscription_ends_time = Carbon::parse($this->expires_at)->diffForHumans();
            $subscription_remaining_milliseconds = Carbon::parse($this->expires_at)->diffInMilliseconds(Carbon::now());
        }
        return array_merge([
            'title' => $this->plan->title ?? '',
            'description' => $this->plan->description ?? '',
            'expires_at' => $this->expires_at,
            'is_expired' => $expirationDate->isPast(),
            'subscription_ends_time' => $subscription_ends_time,
            'subscription_remaining_milliseconds' => $subscription_remaining_milliseconds,
            'days' => $daysRemaining,
            'subscription_string' => $this->stripe_string,
            'amount' => $this->amount,
            'subscription_type' => $subscriptionType,
            'is_canceled' => $this->is_canceled,
        ], $bill, $features);
    }

    /**
     * Get the expiration date as a Carbon instance.
     *
     * @return Carbon
     */
    private function getExpirationDate(): Carbon
    {
        return Carbon::parse($this->expires_at);
    }

    // /**
    //  * Determine the current date based on expiration status.
    //  *
    //  * @param Carbon $expirationDate
    //  * @return Carbon
    //  */
    // private function getCurrentDate(Carbon $expirationDate): Carbon
    // {
    //     return $expirationDate->isPast() ? Carbon::now() : $expirationDate;
    // }

    /**
     * Calculate the remaining days until expiration.
     *
     * @param Carbon $expirationDate
     * @return int
     */
    private function getDaysRemaining(Carbon $expirationDate): int
    {
        $daysRemaining = Carbon::now()->startOfDay()->diffInDays($expirationDate);
        return $expirationDate->isPast() ? $daysRemaining : $daysRemaining;
    }

    /**
     * Determine the price key based on the subscription string.
     *
     * @return string
     */
    private function determinePriceKey(): string
    {
        if (str_ends_with($this->stripe_string, 'monthly')) {
            return $this->plan->monthly_price_key ?? '';
        }

        if (str_ends_with($this->stripe_string, 'annual')) {
            return $this->plan->annual_price_key ?? '';
        }

        return '';
    }

    /**
     * Extract relevant features from the plan.
     *
     * @return array<string, int>
     */
    private function extractFeatures(): array
    {
        if (!$this->plan) {
            return [];
        }
        return collect($this->plan->features)
            ->whereIn('slug', [
                'files-storage',
                'team-members',
                'email-notifications',
                'accommodation',
                'deposit-payment',
                'booking-fee',
                'discount-coupon',
                'custom-payment',
                'custom-booking-link',
                'white-label',
                'access-credentials',
                'webhooks',
                'travel-insurance'
            ])
            ->mapWithKeys(function ($feature) {
                $key = str_replace('-', '_', data_get($feature, 'slug')) . "_size";
                return [
                    $key => data_get($feature, 'size')
                ];
            })
            ->toArray();
    }

    private function nextBill($priceKey, $expiresAt)
    {
        try{
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
            $subscription = Subscription::retrieve($this->subscription_id);
            $customer = \Stripe\Customer::retrieve($subscription->customer);
            $balance = abs($customer->balance);
            $creditBalance = $balance >= 1 ? Cashier::formatAmount($balance) : null;

            // Get the next billing date (UNIX timestamp)
            $nextBillingDate = $subscription->current_period_end;
            $nextBillingDateFormatted = date('d M, Y', $nextBillingDate);
            /**
             * Retrieve plan from stripe
             */
            $plan = $stripe->plans->retrieve($priceKey);
            /**
             * if plan is monthly and subscription is within 3 months of subscription
             * change next bill amount to $1
             */
            $nextBillAmount = $plan->amount ? Cashier::formatAmount($plan->amount) : '';
    
            if ($expiresAt) {
                $date = Carbon::parse($expiresAt)->addDay();
                // $nextBillDate = $date->format('d M, Y');
                $nextBillDate = $nextBillingDateFormatted;
            }
    
            return [
                'plan' => $plan,
                'next_bill_amount' => $nextBillAmount,
                'next_bill_date' => $nextBillDate,
                'creditBalance' => $creditBalance
            ];
        } catch (\Exception $e) {
            return [
                'plan' => null,
                'next_bill_amount' => null,
                'next_bill_date' => null,
                'creditBalance' => null
            ];
        }
    }
}
