<?php

namespace Database\Seeders;

use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;

class PaymentStagingPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Publishable key pk_test_51RjBzXGapRjQfROXT6OJe9xrEvuO04GS4pUeGK1XGLpq5A9ETFT01TbBWJYWNKP6vhHl6SqizoLfsUSSRKkGyn2p00XnX3ssAU
        //Secret key sk_test_51RjBzXGapRjQfROXbAPYjB96q8FDe4Sbxyov4Fvuo89gMYGk4ocvPirNgoXtXIq6T0Jc9fS5uxntOf65SgXRrYpj00KC2NkEuG
        // webhooks whsec_Sywe7gsbsP2ZBDRgbqULSqVCFGBHhnKV

        $plans =
            [
                [
                    'title' => 'Growth',
                    'monthly_price_key' => 'price_1RjC6RGapRjQfROXwwyTxw9r',
                    'annual_price_key' => 'price_1RjC6gGapRjQfROXPQYT1was',
                    'monthly_charge' => '39',
                    'annual_charge' => '29'
                ],
                [
                    'title' => 'Accelerate',
                    'monthly_price_key' => 'price_1RjC5qGapRjQfROXikPcYBr5',
                    'annual_price_key' => 'price_1RjC67GapRjQfROXEhiHT5py',
                    'monthly_charge' => '79',
                    'annual_charge' => '59'
                ],
                [
                    'title' => 'Scale',
                    'monthly_price_key' => 'price_1RjC5EGapRjQfROXDbmqbmUy',
                    'annual_price_key' => 'price_1RjC5YGapRjQfROXLDKv3dAa',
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
