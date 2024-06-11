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
        if(!$expirationDate->isPast()){
            $daysRemaining=  ++$daysRemaining;
        }
        return [            
            'title' => $this->plan ? $this->plan->title : '',
            // 'monthly_string' => $this->plan ? $this->plan->monthly_stripe_string : '',
            // 'annual_string' => $this->plan ? $this->plan->annual_stripe_string : '',
            'description' => $this->plan ? $this->plan->description : '',
            'is_expired' => $expirationDate->isPast(),
            'days' => $daysRemaining,
            'subscription_string' => $this->stripe_string,
        ];
    }
}
