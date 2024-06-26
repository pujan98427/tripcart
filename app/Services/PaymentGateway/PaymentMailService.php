<?php

declare(strict_types = 1);

namespace App\Services\PaymentGateway;

use App\Models\AgencySubscription;
use App\Notifications\SubscriptionPurchasedNotification;
use App\Notifications\SubscriptionRenewNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentMailService
{
    public function subscriptionNotification($subscription): bool
    {
        try {
            $user = Auth::user();
            if($subscription && AgencySubscription::where(["agency_id" => $subscription->agency_id,"plan_id" => $subscription->plan_id])->count() > 1) {
                $user->notify(new SubscriptionRenewNotification($subscription));
            }else{
                $user->notify(new SubscriptionPurchasedNotification($subscription));
            }
            return true;
        } catch (\Exception $exception) {
            Log::channel('notify')->error($exception);
            return false;
        }
    }
    public function subscriptionFailedNotification(): bool
    {
        try {
            
            return true;
        } catch (\Exception $exception) {
            Log::channel('notify')->error($exception);
            return false;
        }
    }
}
