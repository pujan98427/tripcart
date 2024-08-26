<?php

namespace Tests;

use App\Models\User;

trait InitTrait
{
    public function initUser()
    {
        $user = User::factory()->create();
        $agency = $user->agency()->create([
            'title' => 'Agency Title',
            'domain' => 'agency-title',
            'user_id' => $user->id,
        ]);
        $user->agency_id = $agency->id;
        $user->save();
        return [
            "user" => $user,
            "agency" => $agency,
        ];
    }
}
