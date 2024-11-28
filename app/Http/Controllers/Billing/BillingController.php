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
}
