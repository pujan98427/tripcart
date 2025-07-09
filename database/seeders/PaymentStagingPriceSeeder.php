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
        //Publishable key pk_test_51Rh4l0CpS3ihoslhblSOTvEECG4uq9ZJq6pENamy3w0SS3snZV8ywscZ7LobLa0QZK52GS2DnCStJZNDDSgYt9v000p9oHoZ5L
        //Secret key sk_test_51Rh4l0CpS3ihoslhItjTNJKZdhkIuZLQBVwLkM90ROBkyI7bXN5bgKcAEyd5CvxsG8MnKIv5qHwP8RpghV7rUhvu00f021N2l6
        // webhooks whsec_LAeapTer3YVDSobsM18hWTPmoEn3470W
        $plans =
            [
                [
                    'title' => 'Growth',
                    'monthly_price_key' => 'price_1Rh4r2CpS3ihoslh7DIzM9Mw',
                    'annual_price_key' => 'price_1Rh4rLCpS3ihoslhOh5ZDppA',
                    'monthly_charge' => '39',
                    'annual_charge' => '29'
                ],
                [
                    'title' => 'Accelerate',
                    'monthly_price_key' => 'price_1Rh4qLCpS3ihoslhDr3LQ7Fh',
                    'annual_price_key' => 'price_1Rh4qhCpS3ihoslhyfdgNnVf',
                    'monthly_charge' => '79',
                    'annual_charge' => '59'
                ],
                [
                    'title' => 'Scale',
                    'monthly_price_key' => 'price_1Rh4pBCpS3ihoslh5UOPhP29',
                    'annual_price_key' => 'price_1Rh4pXCpS3ihoslhtI4QGb6y',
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
