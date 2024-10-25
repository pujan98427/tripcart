<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class NabilPaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentGateways = [
            [
                'name' => 'Nabil Bank',
                'type' => 'nabil_bank',
                'description' => 'Accept cards through nabil card payment system.'
            ],
        ];
        array_walk($paymentGateways, fn ($paymentGateway) => PaymentGateway::query()->firstOrCreate($paymentGateway));
        $this->call([
            // BankTransferSeeder::class,
            PaymentGatewaysIconSeeder::class,
            GatewayMethodSeeder::class,
        ]);
    }
}
