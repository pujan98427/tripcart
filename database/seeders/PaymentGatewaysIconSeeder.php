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
                'icon' => 'paypal'
            ],
            [
                'type' => 'stripe',
                'icon' => 'stripe'
            ],
            [
                'type' => 'book_now_and_pay_later',
                'icon' => 'book_now_and_pay_later'
            ],
            [
                'type' => 'bank_transfer',
                'icon' => 'bank_transfer'
            ]
        ];

        array_walk($paymentGateways, fn ($paymentGateway) => PaymentGateway::where('type', $paymentGateway['type'])->update(['icon' => $paymentGateway['type']]));
    }
}
