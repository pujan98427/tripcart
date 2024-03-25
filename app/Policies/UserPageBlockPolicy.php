<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserPageBlock;

class UserPageBlockPolicy
{
    public function destroy(User $user, UserPageBlock $userPageBlock): bool
    {
        return $user->id === $userPageBlock->user_id;
    }
}
