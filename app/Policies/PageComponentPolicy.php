<?php

namespace App\Policies;

use App\Models\PageComponent;
use App\Models\User;

class PageComponentPolicy
{
    public function delete(User $user, PageComponent $pageComponent): bool
    {
        return $user->id === $pageComponent->user_id;
    }
}
