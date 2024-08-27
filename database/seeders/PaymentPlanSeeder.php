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
                    'monthly_price_key' => 'price_1MvwIoA2ufBBpFcil77NakSv',
                    'annual_stripe_string' => 'basic_annual',
                    'annual_charge' => '39',
                    'annual_price_key' => 'price_1MvwIoA2ufBBpFciZcrXd3OK',
                    'plan_order' => 1,
                    'features' =>
                    [
                        [
                            "title" => "50 Tours",
                            "is_available" => false,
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
                    'monthly_price_key' => 'price_1PQi3OA2ufBBpFciZfBNOoIp',
                    'annual_stripe_string' => 'plus_annual',
                    'annual_charge' => '55',
                    'annual_price_key' => 'price_1PQi3OA2ufBBpFcie6csCfwS', //price_1PQi3OA2ufBBpFcie6csCfwS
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
                    'monthly_price_key' => 'price_1PQi3oA2ufBBpFciFjmAZsW1',
                    'annual_stripe_string' => 'pro_annual',
                    'annual_charge' => '69',
                    'annual_price_key' => 'price_1PQi4AA2ufBBpFciWRXcD5zM',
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
