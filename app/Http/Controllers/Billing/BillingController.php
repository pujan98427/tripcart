<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentPlanResource;
use App\Models\Agency;
use App\Models\AgencySubscription;
use App\Models\PaymentPlan;
use App\Models\User;
use App\Notifications\TrialEndNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class BillingController extends Controller
{
    public function index()
    {
        return response()->json([
            'active_plan' => currentSubscription(),
            'plans' => PaymentPlanResource::collection(PaymentPlan::orderBy('plan_order')->get()),
            'agency_subscription_time' => agencySubscriptionTime(),
        ], 200);
    }

    public function sendTrialEndingNotification()
    {
        $users = [];
        /**
         * Get all agencies whose trial will end in 1 week
         * (1 week before the trial is going to expire.)
         */
        $agencies = Agency::whereDate('trial_ends_at', now()->addWeek()->toDateString())->with('user')->get();
        foreach ($agencies as $agency) {
            if (!AgencySubscription::where('agency_id', $agency->id)->exists()) {
                $users[] = $agency->user;
            }
        }
        if (count($users) > 0) {
            $notification = new TrialEndNotification();
            Notification::send($users, $notification);
            $users = [];
        }

        /**
         * Get all agencies whose trial ends today
         * (On the same day when the trail is going to expire.)
         */
        $agencies = Agency::whereDate('trial_ends_at', now()->toDateString())->with('user')->get();
        foreach ($agencies as $agency) {
            $users[] = $agency->user;
        }
        if (count($users) > 0) {
            $notification = new TrialEndNotification();
            Notification::send($users, $notification);
            $users = [];
        }

        /**
         * Get all agencies whose trial ended yesterday
         * (next day after the trail is expire)
         */
        $agencies = Agency::whereDate('trial_ends_at', now()->subDay())->with('user')->get();
        foreach ($agencies as $agency) {
            $users[] = $agency->user;
        }
        if (count($users) > 0) {
            $notification = new TrialEndNotification();
            Notification::send($users, $notification);
            $users = [];
        }

        echo "Emails sent successfully";
    }
}
