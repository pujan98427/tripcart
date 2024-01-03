<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::withoutEvents(function () {
            User::create([
                'first_name' => 'Jon',
                'last_name' => 'Doe',
                'slug' => 'jon-doe',
                'email' => 'jon@doe.io',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'user_type' => UserType::TRAVELADMIN->value,
                'is_active' => 1
            ]);

            User::create([
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'slug' => 'jane-doe',
                'email' => 'jane@doe.io',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'user_type' => UserType::TRAVELADMIN->value,
                'is_active' => 1
            ]);
        });
    }
}
