<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now()
        ]);

        User::create([
            'name' => 'Another User',
            'email' => 'another@test.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now()
        ]);
    }
}
