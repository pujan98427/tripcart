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
        $expirationDate = Carbon::parse($this->expires_at);
        $daysRemaining = Carbon::now()->diffInDays($expirationDate);
        if (!$expirationDate->isPast()) {
            $daysRemaining =  ++$daysRemaining;
        }
        $currentDate = $expirationDate->isPast()?Carbon::now():Carbon::parse($this->expires_at);
        $priceKey = '';
        if (str_ends_with($this->stripe_string, 'monthly')) {
            $priceKey = $this->plan->monthly_price_key;
        } else if (str_ends_with($this->stripe_string, 'annual')) {
            $priceKey = $this->plan->annual_price_key;
        }
        $bill = nextBill($currentDate, $this->stripe_string, $priceKey);
        if($bill['next_bill_prorated_amount']==0){
            $bill = nextBill($bill['ends_at']->addDay(), $this->stripe_string, $priceKey,true);
        }
        return [
            'title' => $this->plan ? $this->plan->title : '',
            // 'monthly_string' => $this->plan ? $this->plan->monthly_stripe_string : '',
            // 'annual_string' => $this->plan ? $this->plan->annual_stripe_string : '',
            'description' => $this->plan ? $this->plan->description : '',
            'expires_at'=>$this->expires_at,
            'is_expired' => $expirationDate->isPast(),
            'days' => $daysRemaining,
            'subscription_string' => $this->stripe_string,
            'storage_space' => $this->plan ? $this->plan->storage_space : '',
            'email_size' => $this->plan ? $this->plan->email_size : '',
        ]+$bill;
    }
}
