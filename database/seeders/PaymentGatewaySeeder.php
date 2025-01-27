<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use App\Models\PaymentLabel;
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
                'payment_label' => 'Pay with PayPal',
                'description' => 'Accept credit cards and other payments through PayPal.'
            ],
            [
                'name' => 'Stripe',
                'type' => 'stripe',
                'payment_label' => 'Pay by Card',
                'description' => 'Accept credit cards and other payments through Stripe.'
            ],
            [

                'name' => 'Cybersource',
                'type' => 'cybersource',
                'payment_label' => 'Credit/Debit Card',
                'description' => 'Accept credit/debit cards.'
            ],
            [
                'name' => 'Nabil Bank',
                'type' => 'nabil_bank',
                'payment_label' => 'Credit/Debit Card',
                'description' => 'Accept cards through nabil card payment system.'

            ],
            [
                'name' => 'Book Now & Pay Later',
                'type' => 'book_now_and_pay_later',
                'payment_label' => 'Book Now & Pay Later',
                'description' => 'Allow booking without payment.'
            ],
            [
                'name' => 'Himalayan Bank',
                'type' => 'himalayan_bank',
                'payment_label' => 'Credit/Debit Card',
                'description' => 'Accept cards through himalayan bank card payment system.' // need to ask for confirmation
            ],
        ];
        foreach ($paymentGateways as $paymentGatewayData) {
            // Create or update PaymentGateway
            $gateway = PaymentGateway::updateOrCreate(
                ['type' => $paymentGatewayData['type']],
                [
                    'name' => $paymentGatewayData['name'],
                    'description' => $paymentGatewayData['description']
                ]
            );

            // Create or update PaymentLabel associated with this PaymentGateway
            PaymentLabel::where(['payment_gateway_id' => $gateway->id])->update(
                ['payment_label' => $paymentGatewayData['payment_label']]
            );
        }
        $this->call([
            // BankTransferSeeder::class,
            PaymentGatewaysIconSeeder::class,
            GatewayMethodSeeder::class,
        ]);
    }
}
