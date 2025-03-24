<?php

namespace App\Http\Controllers;

use App\Http\Resources\Webhook\WebhookRegisteredUserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\WebhookServer\WebhookCall;

class WebhookController extends Controller
{
    public function store(Request $request)
    {
        $user = User::latest()->first();

        WebhookCall::create()
            ->url(env('CLIENT_WEBHOOK_URL'))
            ->payload(["user" => new WebhookRegisteredUserResource($user)])
            ->useSecret(env('WEBHOOK_SECRET'))
            ->dispatchSync();

        return response()->json(['message' => 'User registered and webhook sent']);
    }
}
