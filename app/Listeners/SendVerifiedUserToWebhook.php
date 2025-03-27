<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Http\Resources\Webhook\WebhookRegisteredUserResource;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use PgSql\Lob;
use Spatie\WebhookServer\WebhookCall;

class SendVerifiedUserToWebhook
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
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;
        WebhookCall::create()
            ->url(env('CLIENT_WEBHOOK_URL'))
            ->payload(["user" => new WebhookRegisteredUserResource($user)])
            ->useSecret(env('WEBHOOK_SECRET'))
            ->dispatchSync();
    }
}
