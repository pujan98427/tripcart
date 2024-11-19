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
                    'title' => 'Standard',
                    'description' => 'Perfect plan for Starters',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'basic_monthly',
                    'monthly_charge' => '49',
                    'monthly_price_key' => 'price_1QMjVkKxjqwIuBDwF2s3rDyq',
                    'min_price_key' => 'price_1QMjr5KxjqwIuBDw4iUByezB',
                    'annual_stripe_string' => 'basic_annual',
                    'annual_charge' => '39',
                    'annual_price_key' => 'price_1QMjkZKxjqwIuBDwEKnYHoA9',
                    'plan_order' => 1,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "Multi day Tours",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "is_available" => true,
                            "order" => 4
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "is_available" => true,
                            "order" => 5
                        ],
                        [
                            "title" => "Payment Gateways",
                            "is_available" => true,
                            "order" => 6
                        ],
                        [
                            "title" => "Custom Domain",
                            "is_available" => true,
                            "order" => 7
                        ],
                        [
                            "title" => "Email Notifications",
                            "is_available" => true,
                            "order" => 8
                        ],
                        [
                            "title" => "Embed Reviews",
                            "is_available" => true,
                            "order" => 9
                        ],
                        [
                            "title" => "10GB Files Storage",
                            "is_available" => true,
                            "order" => 10
                        ],
                        [
                            "title" => "Accommodation",
                            "is_available" => false,
                            "order" => 11
                        ],
                        [
                            "title" => "Booking Fee",
                            "is_available" => false,
                            "order" => 12
                        ],
                        [
                            "title" => "3 Team Members",
                            "is_available" => true,
                            "order" => 13
                        ],
                    ]
                ],
                [
                    'title' => 'Grow',
                    'description' => 'Perfect plan for Advanced Users',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'plus_monthly',
                    'monthly_charge' => '69',
                    'monthly_price_key' => 'price_1QMjdSKxjqwIuBDwZEyFH3ol',
                    'min_price_key' => 'price_1QMjr5KxjqwIuBDw4iUByezB',
                    'annual_stripe_string' => 'plus_annual',
                    'annual_charge' => '55',
                    'annual_price_key' => 'price_1MvwIoA2ufBBpFcil77NakSv',
                    'plan_order' => 2,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "Multi day Tours",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "is_available" => true,
                            "order" => 4
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "is_available" => true,
                            "order" => 5
                        ],
                        [
                            "title" => "Payment Gateways",
                            "is_available" => true,
                            "order" => 6
                        ],
                        [
                            "title" => "Custom Domain",
                            "is_available" => true,
                            "order" => 7
                        ],
                        [
                            "title" => "Email Notifications",
                            "is_available" => true,
                            "order" => 8
                        ],
                        [
                            "title" => "Embed Reviews",
                            "is_available" => true,
                            "order" => 9
                        ],
                        [
                            "title" => "20GB Files Storage",
                            "is_available" => true,
                            "order" => 10
                        ],
                        [
                            "title" => "Accommodation",
                            "is_available" => true,
                            "order" => 11
                        ],
                        [
                            "title" => "Booking Fee",
                            "is_available" => true,
                            "order" => 12
                        ],
                        [
                            "title" => "8 Team Members",
                            "is_available" => true,
                            "order" => 13
                        ]
                    ]
                ],
                [
                    'title' => 'Professional',
                    'description' => 'Perfect plan for Travel Agencies',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'pro_monthly',
                    'monthly_charge' => '99',
                    'monthly_price_key' => 'price_1QMjhfKxjqwIuBDwSoUujOuo',
                    'min_price_key' => 'price_1QMjr5KxjqwIuBDw4iUByezB',
                    'annual_stripe_string' => 'pro_annual',
                    'annual_charge' => '69',
                    'annual_price_key' => 'price_1MvwIoA2ufBBpFcil77NakSv',
                    'plan_order' => 3,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "Multi day Tours",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "is_available" => true,
                            "order" => 4
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "is_available" => true,
                            "order" => 5
                        ],
                        [
                            "title" => "Payment Gateways",
                            "is_available" => true,
                            "order" => 6
                        ],
                        [
                            "title" => "Custom Domain",
                            "is_available" => true,
                            "order" => 7
                        ],
                        [
                            "title" => "Email Notifications",
                            "is_available" => true,
                            "order" => 8
                        ],
                        [
                            "title" => "Embed Reviews",
                            "is_available" => true,
                            "order" => 9
                        ],
                        [
                            "title" => "25GB Files Storage",
                            "is_available" => true,
                            "order" => 10
                        ],
                        [
                            "title" => "Accommodation",
                            "is_available" => true,
                            "order" => 11
                        ],
                        [
                            "title" => "Booking Fee",
                            "is_available" => true,
                            "order" => 12
                        ],
                        [
                            "title" => "25 Team Members",
                            "is_available" => true,
                            "order" => 13
                        ]
                    ]
                ],
            ];
        collect($plans)->each(fn($plan) => PaymentPlan::create($plan));
    }
}
