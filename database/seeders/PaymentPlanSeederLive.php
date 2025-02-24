<?php

namespace Database\Seeders;

use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PaymentPlanSeederLive extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Schema::disableForeignKeyConstraints();
        // DB::table('payment_plans')->truncate();
        // DB::table('agency_subscriptions')->truncate();
        // DB::table('users')->update(['stripe_id' => null]);
        // Schema::enableForeignKeyConstraints();
        $plans =
            [
                [
                    'title' => 'Growth',
                    'description' => 'Start with essentials settings to create a functional travel agency website.',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'basic_monthly',
                    'annual_stripe_string' => 'basic_annual',
                    'monthly_charge' => '69',
                    'annual_charge' => '49',
                    'trial_price_key' => 'price_1QSCYlH7VZA2M8bAQVBQE609',
                    'monthly_price_key' => 'price_1QSCYPH7VZA2M8bArhnzqRzD',
                    'annual_price_key' => 'price_1QSCZ6H7VZA2M8bAABVW0WQy',
                    'plan_order' => 1,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "slug" => "create-tours",
                            "size" => -1,
                            "is_available" => true,
                            "order" => 1,
                            "tooltip" => "No limits on the number of tours you can create! Create as many as you want and your business requires."
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "slug" => "seo-analysis",
                            "is_available" => true,
                            "order" => 2,
                            "tooltip" => "Enhance your website’s searchability across search engines. Enjoy on-page SEO features like keyword optimization, SEO titles, meta description, and much more."
                        ],
                        [
                            "title" => "Multi day Tours",
                            "slug" => "multi-day-tours",
                            "is_available" => true,
                            "order" => 3,
                            "tooltip" => "Add itineraries with multi-day details. Promote unique experiences with custom prices, rooms, maps, what the price includes/excludes, and much more."
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "slug" => "activity-single-day-tour",
                            "is_available" => true,
                            "order" => 4,
                            "tooltip" => "Create one-day experiences (e.g., food tours, rentals, escape rooms) with pricing, availability, and what's included (e.g., transportation, meals, guides)."
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "slug" => "extra-services",
                            "is_available" => true,
                            "order" => 5,
                            "tooltip" => "Allow customers to add extra services to their bookings. This can range from simple add-ons like guides and maps to exclusive tickets and amenities."
                        ],
                        [
                            "title" => "Payment Gateways",
                            "slug" => "payment-gateways",
                            "is_available" => true,
                            "order" => 6,
                            "tooltip" => "Receive payments from all over the world with a variety of trusted payment methods like PayPal, Stripe and Cybersource."
                        ],
                        [
                            "title" => "Custom Domain",
                            "slug" => "custom-domain",
                            "is_available" => true,
                            "order" => 7,
                            "tooltip" => "Use your own domain name on your website. This helps strengthen your brand and enhance your brand identity across your site."
                        ],
                        [
                            "title" => "Email Notifications",
                            "slug" => "email-notifications",
                            "size" => 1000,
                            "is_available" => true,
                            "order" => 8,
                            "tooltip" => "Automate boring email notifications like booking confirmations, reminders, and updates, keeping your customers informed and engaged."
                        ],
                        [
                            "title" => "Embed Reviews",
                            "slug" => "embed-reviews",
                            "is_available" => true,
                            "order" => 9,
                            "tooltip" => "Showcase 5-star Google, Tripadvisor, and Trustpilot reviews next to your tours to help build customer confidence."
                        ],
                        [
                            "title" => "<strong>3</strong> Team Members",
                            "slug" => "team-members",
                            "size" => 3,
                            "is_available" => true,
                            "order" => 10,
                            "tooltip" => "Give 3 team members admin or manager-level access helping manage website content and settings."
                        ],
                        [
                            "title" => "<strong>10GB</strong>  Files Storage",
                            "slug" => "files-storage",
                            "size" => 10,
                            "is_available" => true,
                            "order" => 11,
                            "tooltip" => "Get 10GB of media storage for photos and videos on your website."
                        ],
                        [
                            "title" => "Deposit Payment",
                            "slug" => "deposit-payment",
                            "size" => 0,
                            "is_available" => false,
                            "order" => 12,
                            "tooltip" => "Add a deposit to all your tours and activities. You can either choose the fees to be a percentage of the total or a set fixed price. "
                        ],
                        [
                            "title" => "Accommodation",
                            "slug" => "accommodation",
                            "is_available" => false,
                            "size" => 0,
                            "order" => 13,
                            "tooltip" => "Create custom rooms with details talking about capacity, description and more. This can range from budget tent-beds to luxurious 5-star hotel rooms."
                        ],
                        [
                            "title" => "Booking Fee",
                            "slug" => "booking-fee",
                            "is_available" => false,
                            "size" => 0,
                            "order" => 14,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Discount Coupon",
                            "slug" => "discount-coupon",
                            "is_available" => false,
                            "size" => 0,
                            "order" => 15,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Custom Payment",
                            "slug" => "custom-payment",
                            "is_available" => false,
                            "size" => 0,
                            "order" => 16,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Custom booking link",
                            "slug" => "custom-booking-link",
                            "is_available" => false,
                            "size" => 0,
                            "order" => 17,
                            "tooltip" => "Create a custom booking link for your tours and activities. This can be used to share the booking link with your customers."
                        ],
                    ]
                ],
                [
                    'title' => 'Accelerate',
                    'description' => 'Grow your travel business with advanced features and increase your revenue.',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'plus_monthly',
                    'annual_stripe_string' => 'plus_annual',
                    'monthly_charge' => '129',
                    'annual_charge' => '99',
                    'trial_price_key' => 'price_1QSCaqH7VZA2M8bAvaIKBTIh',
                    'monthly_price_key' => 'price_1QSCagH7VZA2M8bAqDwT6WFS',
                    'annual_price_key' => 'price_1QSCb1H7VZA2M8bA6PV6O4wP',
                    'plan_order' => 2,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "slug" => "create-tours",
                            "size" => -1,
                            "is_available" => true,
                            "order" => 1,
                            "tooltip" => "No limits on the number of tours you can create! Create as many as you want and your business requires."
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "slug" => "seo-analysis",
                            "is_available" => true,
                            "order" => 2,
                            "tooltip" => "Enhance your website’s searchability across search engines. Enjoy on-page SEO features like keyword optimization, SEO titles, meta description, and much more."
                        ],
                        [
                            "title" => "Multi day Tours",
                            "slug" => "multi-day-tours",
                            "is_available" => true,
                            "order" => 3,
                            "tooltip" => "Add itineraries with multi-day details. Promote unique experiences with custom prices, rooms, maps, what the price includes/excludes, and much more."
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "slug" => "activity-single-day-tour",
                            "is_available" => true,
                            "order" => 4,
                            "tooltip" => "Create one-day experiences (e.g., food tours, rentals, escape rooms) with pricing, availability, and what's included (e.g., transportation, meals, guides)."
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "slug" => "extra-services",
                            "is_available" => true,
                            "order" => 5,
                            "tooltip" => "Allow customers to add extra services to their bookings. This can range from simple add-ons like guides and maps to exclusive tickets and amenities."
                        ],
                        [
                            "title" => "Payment Gateways",
                            "slug" => "payment-gateways",
                            "is_available" => true,
                            "order" => 6,
                            "tooltip" => "Receive payments from all over the world with a variety of trusted payment methods like PayPal, Stripe and Cybersource."
                        ],
                        [
                            "title" => "Custom Domain",
                            "slug" => "custom-domain",
                            "is_available" => true,
                            "order" => 7,
                            "tooltip" => "Use your own domain name on your website. This helps strengthen your brand and enhance your brand identity across your site."
                        ],
                        [
                            "title" => "Email Notifications",
                            "slug" => "email-notifications",
                            "size" => 1000,
                            "is_available" => true,
                            "order" => 8,
                            "tooltip" => "Automate boring email notifications like booking confirmations, reminders, and updates, keeping your customers informed and engaged."
                        ],
                        [
                            "title" => "Embed Reviews",
                            "slug" => "embed-reviews",
                            "is_available" => true,
                            "order" => 9,
                            "tooltip" => "Showcase 5-star Google, Tripadvisor, and Trustpilot reviews next to your tours to help build customer confidence."
                        ],
                        [
                            "title" => "<strong>8</strong> Team Members",
                            "slug" => "team-members",
                            "size" => 8,
                            "is_available" => true,
                            "order" => 10,
                            "tooltip" => "Give 8 team members admin or manager-level access helping manage website content and settings."
                        ],
                        [
                            "title" => "<strong>20GB</strong>  Files Storage",
                            "slug" => "files-storage",
                            "size" => 20,
                            "is_available" => true,
                            "order" => 11,
                            "tooltip" => "Get 20GB of media storage for photos and videos on your website."
                        ],
                        [
                            "title" => "Deposit Payment",
                            "slug" => "deposit-payment",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 12,
                            "tooltip" => "Add a deposit to all your tours and activities. You can either choose the fees to be a percentage of the total or a set fixed price. "
                        ],
                        [
                            "title" => "Accommodation",
                            "slug" => "accommodation",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 13,
                            "tooltip" => "Create custom rooms with details talking about capacity, description and more. This can range from budget tent-beds to luxurious 5-star hotel rooms."
                        ],
                        [
                            "title" => "Booking Fee",
                            "slug" => "booking-fee",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 14,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Discount Coupon",
                            "slug" => "discount-coupon",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 15,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Custom Payment",
                            "slug" => "custom-payment",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 16,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Custom booking link",
                            "slug" => "custom-booking-link",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 17,
                            "tooltip" => "Create a custom booking link for your tours and activities. This can be used to share the booking link with your customers."
                        ],
                    ]
                ],
                [
                    'title' => 'Scale',
                    'description' => 'Scale your travel business with advanced features and functionalities.',
                    'currency' => 'USD',
                    'monthly_stripe_string' => 'pro_monthly',
                    'annual_stripe_string' => 'pro_annual',
                    'monthly_charge' => '199',
                    'annual_charge' => '149',
                    'trial_price_key' => 'price_1QSCbwH7VZA2M8bAwzlsfzN3',
                    'monthly_price_key' => 'price_1QSCbnH7VZA2M8bAPIvIwUJ6',
                    'annual_price_key' => 'price_1QSCcCH7VZA2M8bATtobjdG2',
                    'plan_order' => 3,
                    'features' =>
                    [
                        [
                            "title" => "Create Unlimited Tours",
                            "slug" => "create-tours",
                            "size" => -1,
                            "is_available" => true,
                            "order" => 1,
                            "tooltip" => "No limits on the number of tours you can create! Create as many as you want and your business requires."
                        ],
                        [
                            "title" => "Advanced SEO Analysis",
                            "slug" => "seo-analysis",
                            "is_available" => true,
                            "order" => 2,
                            "tooltip" => "Enhance your website’s searchability across search engines. Enjoy on-page SEO features like keyword optimization, SEO titles, meta description, and much more."
                        ],
                        [
                            "title" => "Multi day Tours",
                            "slug" => "multi-day-tours",
                            "is_available" => true,
                            "order" => 3,
                            "tooltip" => "Add itineraries with multi-day details. Promote unique experiences with custom prices, rooms, maps, what the price includes/excludes, and much more."
                        ],
                        [
                            "title" => "Activity/Single Day Tour",
                            "slug" => "activity-single-day-tour",
                            "is_available" => true,
                            "order" => 4,
                            "tooltip" => "Create one-day experiences (e.g., food tours, rentals, escape rooms) with pricing, availability, and what's included (e.g., transportation, meals, guides)."
                        ],
                        [
                            "title" => "Add-ons (Extra Services)",
                            "slug" => "extra-services",
                            "is_available" => true,
                            "order" => 5,
                            "tooltip" => "Allow customers to add extra services to their bookings. This can range from simple add-ons like guides and maps to exclusive tickets and amenities."
                        ],
                        [
                            "title" => "Payment Gateways",
                            "slug" => "payment-gateways",
                            "is_available" => true,
                            "order" => 6,
                            "tooltip" => "Receive payments from all over the world with a variety of trusted payment methods like PayPal, Stripe and Cybersource."
                        ],
                        [
                            "title" => "Custom Domain",
                            "slug" => "custom-domain",
                            "is_available" => true,
                            "order" => 7,
                            "tooltip" => "Use your own domain name on your website. This helps strengthen your brand and enhance your brand identity across your site."
                        ],
                        [
                            "title" => "Email Notifications",
                            "slug" => "email-notifications",
                            "size" => 1000,
                            "is_available" => true,
                            "order" => 8,
                            "tooltip" => "Automate boring email notifications like booking confirmations, reminders, and updates, keeping your customers informed and engaged."
                        ],
                        [
                            "title" => "Embed Reviews",
                            "slug" => "embed-reviews",
                            "is_available" => true,
                            "order" => 9,
                            "tooltip" => "Showcase 5-star Google, Tripadvisor, and Trustpilot reviews next to your tours to help build customer confidence."
                        ],
                        [
                            "title" => "<strong>25</strong> Team Members",
                            "slug" => "team-members",
                            "size" => 25,
                            "is_available" => true,
                            "order" => 10,
                            "tooltip" => "Give 25 team members admin or manager-level access helping manage website content and settings."
                        ],
                        [
                            "title" => "<strong>40GB</strong> Files Storage",
                            "slug" => "files-storage",
                            "size" => 40,
                            "is_available" => true,
                            "order" => 11,
                            "tooltip" => "Get 40GB of media storage for photos and videos on your website."
                        ],
                        [
                            "title" => "Deposit Payment",
                            "slug" => "deposit-payment",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 12,
                            "tooltip" => "Add a deposit to all your tours and activities. You can either choose the fees to be a percentage of the total or a set fixed price. "
                        ],
                        [
                            "title" => "Accommodation",
                            "slug" => "accommodation",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 13,
                            "tooltip" => "Create custom rooms with details talking about capacity, description and more. This can range from budget tent-beds to luxurious 5-star hotel rooms."
                        ],
                        [
                            "title" => "Booking Fee",
                            "slug" => "booking-fee",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 14,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Discount Coupon",
                            "slug" => "discount-coupon",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 15,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Custom Payment",
                            "slug" => "custom-payment",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 16,
                            "tooltip" => "Cover booking fees yourself or pass them on to your customers for more transparency. For e.g., if a booking fee is $5, you can either cover the cost yourself or add it to the total price."
                        ],
                        [
                            "title" => "Custom booking link",
                            "slug" => "custom-booking-link",
                            "is_available" => true,
                            "size" => 1,
                            "order" => 17,
                            "tooltip" => "Create a custom booking link for your tours and activities. This can be used to share the booking link with your customers."
                        ],
                    ]
                ],
            ];
        collect($plans)->each(fn($plan) => PaymentPlan::updateOrCreate(['title' => $plan['title']], $plan));
    }
}
