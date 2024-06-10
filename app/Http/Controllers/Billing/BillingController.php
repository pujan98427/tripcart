<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentPlanResource;
use App\Models\PaymentPlan;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        $subscription = auth()->user()->subscriptions()->active()->latest()->first();
        return response()->json([
            'active_plan' => $subscription ? $subscription->name : null,
            'plans' => PaymentPlanResource::collection(PaymentPlan::orderBy('plan_order')->get())
        ], 200);
    }
}
