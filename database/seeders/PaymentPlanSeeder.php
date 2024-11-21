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
                    'title' => 'Growth',
                    'description' => 'Start with essentials settings to create a functional travel agency website.',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'basic_monthly',
                    'monthly_charge' => '49',
                    'monthly_price_key' => 'price_1QN8Q8KxjqwIuBDwNmnnxYd8',
                    'annual_stripe_string' => 'basic_annual',
                    'annual_charge' => '39',
                    'annual_price_key' => 'price_1QNTYGKxjqwIuBDwC7EOPk2w',
                    'trial_price_key' => 'price_1QN90oKxjqwIuBDwXZWeMb4p',
                    'plan_order' => 1,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "slug" => "create-tours",
                            "size" => -1,
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "slug" => "seo-analysis",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "Multi day Tours",
                            "slug" => "multi-day-tours",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "slug" => "activity-single-day-tour",
                            "is_available" => true,
                            "order" => 4
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "slug" => "extra-services",
                            "is_available" => true,
                            "order" => 5
                        ],
                        [
                            "title" => "Payment Gateways",
                            "slug" => "payment-gateways",
                            "is_available" => true,
                            "order" => 6
                        ],
                        [
                            "title" => "Custom Domain",
                            "slug" => "custom-domain",
                            "is_available" => true,
                            "order" => 7
                        ],
                        [
                            "title" => "Email Notifications",
                            "slug" => "email-notifications",
                            "size" => 1000,
                            "is_available" => true,
                            "order" => 8
                        ],
                        [
                            "title" => "Embed Reviews",
                            "slug" => "embed-reviews",
                            "is_available" => true,
                            "order" => 9
                        ],
                        [
                            "title" => "<strong>3</strong> Team Members",
                            "slug" => "team-members",
                            "size" => 3,
                            "is_available" => true,
                            "order" => 10
                        ],
                        [
                            "title" => "<strong>10GB</strong>  Files Storage",
                            "slug" => "files-storage",
                            "size" => 10,
                            "is_available" => true,
                            "order" => 11
                        ],
                        [
                            "title" => "Deposit Payment",
                            "slug" => "deposit-payment",
                            "size" => 10,
                            "is_available" => false,
                            "order" => 12
                        ],
                        [
                            "title" => "Accommodation",
                            "slug" => "accommodation",
                            "is_available" => false,
                            "order" => 13
                        ],
                        [
                            "title" => "Booking Fee",
                            "slug" => "booking-fee",
                            "is_available" => false,
                            "order" => 14
                        ],
                      
                    ]
                ],
                [
                    'title' => 'Accelerate',
                    'description' => 'Grow your travel business with advanced features and increase your revenue.',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'plus_monthly',
                    'monthly_charge' => '69',
                    'monthly_price_key' => 'price_1QMjdSKxjqwIuBDwZEyFH3ol',
                    'trial_price_key' => 'price_1QMjr5KxjqwIuBDw4iUByezB',
                    'annual_stripe_string' => 'plus_annual',
                    'annual_charge' => '55',
                    'annual_price_key' => 'price_1MvwIoA2ufBBpFcil77NakSv',
                    'plan_order' => 2,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "slug" => "create-tours",
                            "size" => -1,
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "slug" => "seo-analysis",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "Multi day Tours",
                            "slug" => "multi-day-tours",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "slug" => "activity-single-day-tour",
                            "is_available" => true,
                            "order" => 4
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "slug" => "extra-services",
                            "is_available" => true,
                            "order" => 5
                        ],
                        [
                            "title" => "Payment Gateways",
                            "slug" => "payment-gateways",
                            "is_available" => true,
                            "order" => 6
                        ],
                        [
                            "title" => "Custom Domain",
                            "slug" => "custom-domain",
                            "is_available" => true,
                            "order" => 7
                        ],
                        [
                            "title" => "Email Notifications",
                            "slug" => "email-notifications",
                            "size" => 1000,
                            "is_available" => true,
                            "order" => 8
                        ],
                        [
                            "title" => "Embed Reviews",
                            "slug" => "embed-reviews",
                            "is_available" => true,
                            "order" => 9
                        ],
                        [
                            "title" => "<strong>8</strong> Team Members",
                            "slug" => "team-members",
                            "size" => 8,
                            "is_available" => true,
                            "order" => 10
                        ],
                        [
                            "title" => "<strong>20GB</strong>  Files Storage",
                            "slug" => "files-storage",
                            "size" => 20,
                            "is_available" => true,
                            "order" => 11
                        ],
                        [
                            "title" => "Deposit Payment",
                            "slug" => "deposit-payment",
                            "is_available" => true,
                            "order" => 12
                        ],
                        [
                            "title" => "Accommodation",
                            "slug" => "accommodation",
                            "is_available" => true,
                            "order" => 13
                        ],
                        [
                            "title" => "Booking Fee",
                            "slug" => "booking-fee",
                            "is_available" => true,
                            "order" => 14
                        ],
                      
                    ]
                ],
                [
                    'title' => 'Scale',
                    'description' => 'Scale your travel business with advanced features and functionalities.',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'pro_monthly',
                    'monthly_charge' => '99',
                    'monthly_price_key' => 'price_1QMjhfKxjqwIuBDwSoUujOuo',
                    'trial_price_key' => 'price_1QMjr5KxjqwIuBDw4iUByezB',
                    'annual_stripe_string' => 'pro_annual',
                    'annual_charge' => '69',
                    'annual_price_key' => 'price_1MvwIoA2ufBBpFcil77NakSv',
                    'plan_order' => 3,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "slug" => "create-tours",
                            "size" => -1,
                            "is_available" => true,
                            "order" => 1
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "slug" => "seo-analysis",
                            "is_available" => true,
                            "order" => 2
                        ],
                        [
                            "title" => "Multi day Tours",
                            "slug" => "multi-day-tours",
                            "is_available" => true,
                            "order" => 3
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "slug" => "activity-single-day-tour",
                            "is_available" => true,
                            "order" => 4
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "slug" => "extra-services",
                            "is_available" => true,
                            "order" => 5
                        ],
                        [
                            "title" => "Payment Gateways",
                            "slug" => "payment-gateways",
                            "is_available" => true,
                            "order" => 6
                        ],
                        [
                            "title" => "Custom Domain",
                            "slug" => "custom-domain",
                            "is_available" => true,
                            "order" => 7
                        ],
                        [
                            "title" => "Email Notifications",
                            "slug" => "email-notifications",
                            "size" => 1000,
                            "is_available" => true,
                            "order" => 8
                        ],
                        [
                            "title" => "Embed Reviews",
                            "slug" => "embed-reviews",
                            "is_available" => true,
                            "order" => 9
                        ],
                        [
                            "title" => "<strong>25</strong> Team Members",
                            "slug" => "team-members",
                            "size" => 25,
                            "is_available" => true,
                            "order" => 10
                        ],
                        [
                            "title" => "<strong>40GB</strong> Files Storage",
                            "slug" => "files-storage",
                            "size" => 40,
                            "is_available" => true,
                            "order" => 11
                        ],
                        [
                            "title" => "Deposit Payment",
                            "slug" => "deposit-payment",
                            "is_available" => true,
                            "order" => 12
                        ],
                        [
                            "title" => "Accommodation",
                            "slug" => "accommodation",
                            "is_available" => true,
                            "order" => 13
                        ],
                        [
                            "title" => "Booking Fee",
                            "slug" => "booking-fee",
                            "is_available" => true,
                            "order" => 14
                        ],
                      
                    ]
                ],
            ];
        collect($plans)->each(fn($plan) => PaymentPlan::create($plan));
    }
}
