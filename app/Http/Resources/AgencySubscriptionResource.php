<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgencySubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $expirationDate = $this->getExpirationDate();

        $currentDate = $this->getCurrentDate($expirationDate);

        $daysRemaining = $this->getDaysRemaining($expirationDate);

        $priceKey = $this->determinePriceKey();
        // dd($priceKey);
        $bill = nextBill($currentDate->addDay(), $this->stripe_string, $priceKey, true);
        // dd($bill);
        // if ($bill['next_bill_prorated_amount'] === 0) {
        //     $bill = $this->calculateNextBill($bill['ends_at']->addDay(), $priceKey, true);
        // }

        $features = $this->extractFeatures();

        return array_merge([
            'title' => $this->plan->title ?? '',
            'description' => $this->plan->description ?? '',
            'expires_at' => $this->expires_at,
            'is_expired' => $expirationDate->isPast(),
            'days' => $daysRemaining,
            'subscription_string' => $this->stripe_string,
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

    /**
     * Determine the current date based on expiration status.
     *
     * @param Carbon $expirationDate
     * @return Carbon
     */
    private function getCurrentDate(Carbon $expirationDate): Carbon
    {
        return $expirationDate->isPast() ? Carbon::now() : $expirationDate;
    }

    /**
     * Calculate the remaining days until expiration.
     *
     * @param Carbon $expirationDate
     * @return int
     */
    private function getDaysRemaining(Carbon $expirationDate): int
    {
        $daysRemaining = Carbon::now()->diffInDays($expirationDate);
        return $expirationDate->isPast() ? $daysRemaining : $daysRemaining + 1;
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
     * Calculate the next billing details.
     *
     * @param Carbon $currentDate
     * @param string $priceKey
     * @param bool $isRetry
     * @return array
     */
    private function calculateNextBill(Carbon $currentDate, string $priceKey, bool $isRetry = false): array
    {
        return nextBill($currentDate, $this->stripe_string, $priceKey, $isRetry);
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
            ->whereIn('slug', ['files-storage', 'team-members', 'email-notifications'])
            ->mapWithKeys(function ($feature) {
                $key = str_replace('-', '_', $feature['slug']) . "_size";
                return [$key => $feature['size']];
            })
            ->toArray();
    }
}
