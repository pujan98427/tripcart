<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserAgencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = \App\Models\User::all();

        $users->each(function ($user) {
            $userAgency = new \App\Models\UserAgency();
            $userAgency->agency_id = $user->agency_id;
            $userAgency->user_id = $user->id;
            $userAgency->designation = $user->designation;
            $userAgency->save();
        });
    }
}
