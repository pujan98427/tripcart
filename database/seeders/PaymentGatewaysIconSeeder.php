<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentGatewaysIconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentGateways = [
            [
                'type' => 'paypal',
                'icon' => 'images/payment/paypal.png'
            ],
            [
                'type' => 'stripe',
                'icon' => 'images/payment/stripe.png'
            ],
            [
                'type' => 'book_now_and_pay_later',
                'icon' => 'images/payment/book_now_and_pay_later.png'
            ],
            [
                'type' => 'bank_transfer',
                'icon' => 'images/payment/bank_transfer.png'
            ]
        ];

        array_walk($paymentGateways, fn ($paymentGateway) => PaymentGateway::where('type', $paymentGateway['type'])->update(['icon' => $paymentGateway['icon']]));
    }
}
