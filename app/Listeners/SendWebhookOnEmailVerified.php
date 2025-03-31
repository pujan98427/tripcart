<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Verified;
use App\Http\Resources\Webhook\WebhookRegisteredUserResource;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Spatie\WebhookServer\WebhookCall;

class SendWebhookOnEmailVerified
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Verified $event): void
    {
        $user = $event->user;
        WebhookCall::create()
            ->url(env('CLIENT_WEBHOOK_URL'))
            ->payload(["user" => new WebhookRegisteredUserResource($user)])
            ->useSecret(env('WEBHOOK_SECRET'))
            ->dispatchSync();
    }
}
