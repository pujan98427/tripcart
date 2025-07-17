<?php

namespace Database\Seeders;

use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;

class PaymentUatPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Publishable key pk_test_a4JbwryRs4YgNcczBonog7ql005CaYESkm
        //Secret key sk_test_lCAJZLg1E4V0z53wBx9PmwCA00ls8043zo
        // webhooks whsec_IVbzo37YRmKVdsM0cZztBSRVc85Yrgaa
        $plans =
            [
                [
                    'title' => 'Growth',
                    'monthly_price_key' => 'price_1RdmSzHa43Vx8a4k4U4DD9d3',
                    'annual_price_key' => 'price_1RdmTDHa43Vx8a4kUQWxzTSM',
                    'monthly_charge' => '39',
                    'annual_charge' => '29'
                ],
                [
                    'title' => 'Accelerate',
                    'monthly_price_key' => 'price_1RdmSFHa43Vx8a4kx9kkwhJi',
                    'annual_price_key' => 'price_1RdmSVHa43Vx8a4k6jADmJZi',
                    'monthly_charge' => '79',
                    'annual_charge' => '59'
                ],
                [
                    'title' => 'Scale',
                    'monthly_price_key' => 'price_1RdmRfHa43Vx8a4kigaOmAn2',
                    'annual_price_key' => 'price_1RdmRxHa43Vx8a4kjamfzIeM',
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
