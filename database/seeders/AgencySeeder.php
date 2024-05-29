<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\TravelCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();
        try {
            if ($category = TravelCategory::first()) {
                $user = User::create([
                    'first_name' => 'Travel',
                    'last_name' => 'Engine',
                    'slug' => 'travel-engine',
                    'email' => 'codewing@gmail.com',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'user_type' => 'travel_admin',
                    'is_active' => true
                ]);
                Agency::create([
                    'user_id' => $user->id,
                    'has_custom_domain' => true,
                    'title' => "Travel Engine",
                    'travel_category_id' => $category->id,
                    'domain' => 'travel-engine',
                    'custom_domain' => 'http://saas.prod',
                    'currency' => '$' // saving currency as USD in default
                ]);
                Artisan::call('app:initial-resource-command', ['email' => "codewing@gmail.com"]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
