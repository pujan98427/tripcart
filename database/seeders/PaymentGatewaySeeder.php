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
                'description' => 'Accept credit cards and other payments through PayPal.'
            ],
            [
                'name' => 'Stripe',
                'type' => 'stripe',
                'description' => 'Accept credit cards and other payments through Stripe.'
            ],
            [

                'name' => 'Credit/Debit Card',
                'type' => 'cybersource',
                'description' => 'Accept credit/debit cards.'
            ],
            [
                'name' => 'Nabil Bank',
                'type' => 'nabil_bank',
                'description' => 'Accept cards through nabil card payment system.'

            ],
            [
                'name' => 'Book Now & Pay Later',
                'type' => 'book_now_and_pay_later',
                'description' => 'Allow booking without payment.'
            ]
        ];
        foreach ($paymentGateways as $paymentGateway) {
            PaymentGateway::updateOrCreate(
                ['type' => $paymentGateway['type']],
                $paymentGateway
            );
        }
        $this->call([
            // BankTransferSeeder::class,
            PaymentGatewaysIconSeeder::class,
            GatewayMethodSeeder::class,
        ]);
    }
}
