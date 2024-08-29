<?php

namespace Database\Seeders;

use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PaymentPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('payment_plans')->truncate();
        DB::table('agency_subscriptions')->truncate();
        DB::table('users')->update(['stripe_id' => null]);
        Schema::enableForeignKeyConstraints();
        $plans =
            [
                [
                    'title' => 'Basic',
                    'description' => 'Perfect plan for Starters',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'basic_monthly',
                    'monthly_charge' => '49',
                    'monthly_price_key' => 'price_1PsJUYH7VZA2M8bAYlrYcEGS',
                    'annual_stripe_string' => 'basic_annual',
                    'annual_charge' => '39',
                    'annual_price_key' => 'price_1PsJVCH7VZA2M8bAiKrvwj6S',
                    'plan_order' => 1,
                    'features' =>
                    [
                        [
                            "title" => "50 Tours",
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "1 User",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "1000 emails per month",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "10 GB Storage",
                            "is_available" => true,
                            "order" => 4
                        ]
                    ]
                ],
                [
                    'title' => 'Plus',
                    'description' => 'Perfect plan for Advanced Users',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'plus_monthly',
                    'monthly_charge' => '69',
                    'monthly_price_key' => 'price_1PsJUlH7VZA2M8bA7rHdjird',
                    'annual_stripe_string' => 'plus_annual',
                    'annual_charge' => '55',
                    'annual_price_key' => 'price_1PsJVoH7VZA2M8bAK75z2Hld', //price_1PQi3OA2ufBBpFcie6csCfwS
                    'plan_order' => 2,
                    'features' =>
                    [
                        [
                            "title" => "100 Tours",
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "5 User",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "2000 emails per month",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "15 GB Storage",
                            "is_available" => true,
                            "order" => 4
                        ]
                    ]
                ],
                [
                    'title' => 'Pro',
                    'description' => 'Perfect plan for Travel Agencies',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'pro_monthly',
                    'monthly_charge' => '99',
                    'monthly_price_key' => 'price_1PsJUtH7VZA2M8bAKDO15aVw',
                    'annual_stripe_string' => 'pro_annual',
                    'annual_charge' => '69',
                    'annual_price_key' => 'price_1PsJW2H7VZA2M8bAeJxxM6I7',
                    'plan_order' => 3,
                    'features' =>
                    [
                        [
                            "title" => "Unlimited Tours",
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "10 User",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "5000 emails per month",
                            "is_available" => true
                        ],
                        [
                            "title" => "20 GB Storage",
                            "is_available" => true,
                            "order" => 3
                        ]
                    ]
                ],
            ];
        collect($plans)->each(fn($plan) => PaymentPlan::create($plan));
    }
}
