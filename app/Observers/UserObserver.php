<?php

namespace App\Observers;

use App\Jobs\ProcessTripPriceCategoryJob;
use App\Models\User;
use App\Enums\UserType;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        if ($user->user_type === UserType::TRAVELADMIN->value) {
            ProcessTripPriceCategoryJob::dispatch($user->id);
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
