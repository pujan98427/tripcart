<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentGateways = [
            [
                'name' => 'PayPal',
                'type' => 'paypal',
                'description' => 'PayPal is the faster, safer way to send and receive money or make an online payment.'
            ],
            [
                'name' => 'Stripe',
                'type' => 'stripe',
                'description' => 'Stripe powers online and in-person payment processing and financial solutions for businesses of all sizes.'
            ],
            [
                'name' => 'Book Now & Pay Later',
                'type' => 'book_now_and_pay_later',
                'description' => 'Book now and pay later.'
            ],
            [
                'name' => 'Bank Transfer',
                'type' => 'bank_transfer',
                'description' => 'Bank Transfer.'
            ],
        ];

        array_walk($paymentGateways, fn ($paymentGateway) => PaymentGateway::query()->firstOrCreate($paymentGateway));
    }
}
