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
                'icon' => 'images/payment/paypal.png',
                'sort_order' => 1
            ],
            [
                'type' => 'stripe',
                'icon' => 'images/payment/stripe.png',
                'sort_order'=> 2
            ],
            
            [
                'type' => 'bank_transfer',
                'icon' => 'images/payment/bank_transfer.png',
                'sort_order' => 3
            ],
            [
                'type' => 'cybersource',
                'icon' => 'images/payment/bank_transfer.png',
                'sort_order' => 4
            ],
            [
                'type' => 'nabil_bank',
                'icon' => 'images/payment/nabil_bank.png',
                'sort_order'=> 5
            ],
            
            [
                'type' => 'custom_booking_link',
                'icon' => 'images/payment/book_now_and_pay_later.png',
                'sort_order'=> 6
            ],
            [
                'type' => 'book_now_and_pay_later',
                'icon' => 'images/payment/book_now_and_pay_later.png',
                'sort_order'=> 7
            ],
        ];

        array_walk($paymentGateways, fn($paymentGateway) => PaymentGateway::where('type', $paymentGateway['type'])->update(['icon' => $paymentGateway['icon'], 'sort_order' => $paymentGateway['sort_order']]));
    }
}
