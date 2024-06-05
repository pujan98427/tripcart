<?php

namespace Database\Seeders;

use App\Models\PaymentPlan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans =
        [
            [
                'title' => 'Starter',
                'description' => 'For agency, looking for an advanced features.',
                'currency' => 'USD',
                'monthly_stripe_string' => 'starter_monthly',
                'monthly_charge' => '12',
                'monthly_price_key' => 'price_1MvwIoA2ufBBpFcil77NakSv',
                'annual_stripe_string' => 'starter_annual',
                'annual_charge' => '9',
                'annual_price_key' => 'price_1MvwIoA2ufBBpFciZcrXd3OK'
            ],
        ];
        collect($plans)->each(fn ($plan) => PaymentPlan::create($plan));
    }
}
