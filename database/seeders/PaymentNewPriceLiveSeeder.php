<?php

namespace Database\Seeders;

use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;

class PaymentNewPriceLiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans =
            [
                [
                    'title' => 'Growth',
                    'monthly_price_key' => 'price_1QyoRrH7VZA2M8bAq29uUjjp',
                    'annual_price_key' => 'price_1QyoSCH7VZA2M8bA4Y00VCwr',
                    'monthly_charge' => '39',
                    'annual_charge' => '29'
                ],
                [
                    'title' => 'Accelerate',
                    'monthly_price_key' => 'price_1QyoSdH7VZA2M8bAXeT07Qby',
                    'annual_price_key' => 'price_1QyoSsH7VZA2M8bA85XKKcBb',
                    'monthly_charge' => '79',
                    'annual_charge' => '59'
                ],
                [
                    'title' => 'Scale',
                    'monthly_price_key' => 'price_1QyoTKH7VZA2M8bAP8EkXBCr',
                    'annual_price_key' => 'price_1QyoTZH7VZA2M8bAkwWkSrLl',
                    'monthly_charge' => '99',
                    'annual_charge' => '79'
                ],
            ];
        foreach ($plans as $plan) {
            if(PaymentPlan::where('title', $plan['title'])->exists()){
                PaymentPlan::where('title', $plan['title'])->update([
                    'monthly_price_key' => $plan['monthly_price_key'],
                    'annual_price_key' => $plan['annual_price_key'],
                    'monthly_charge' => $plan['monthly_charge'],
                    'annual_charge' => $plan['annual_charge']
                ]);
            }
        }
    }
}
