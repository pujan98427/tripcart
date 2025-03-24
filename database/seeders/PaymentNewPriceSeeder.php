<?php

namespace Database\Seeders;

use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;

class PaymentNewPriceSeeder extends Seeder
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
                    'monthly_price_key' => 'price_1R2SlAKxjqwIuBDwMT8C99tz',
                    'annual_price_key' => 'price_1R2SmaKxjqwIuBDw6I7Wmmnp',
                    'monthly_charge' => '39',
                    'annual_charge' => '29'
                ],
                [
                    'title' => 'Accelerate',
                    'monthly_price_key' => 'price_1R2SlvKxjqwIuBDwdQLCuIie',
                    'annual_price_key' => 'price_1R2SodKxjqwIuBDwjhbngnTb',
                    'monthly_charge' => '79',
                    'annual_charge' => '59'
                ],
                [
                    'title' => 'Scale',
                    'monthly_price_key' => 'price_1R2Sm9KxjqwIuBDwXOGfDgqz',
                    'annual_price_key' => 'price_1R2SpxKxjqwIuBDwLVQJzRqP',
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
