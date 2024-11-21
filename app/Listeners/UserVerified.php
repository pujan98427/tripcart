<?php

namespace App\Listeners;

use App\Models\User;
use App\Notifications\UserVerifiedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserVerified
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
    public function handle(object $event): void
    {
        // Send the notification for the new users only
        $user = User::where('email', $event->user->email)->whereNull('last_seen_at')->first();
        if (!blank($user)){
            $user->notify(new UserVerifiedNotification());
        }
    }
}
