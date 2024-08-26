<?php

namespace Database\Seeders;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayCredentialField;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankTransferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentGateway::create([
            'name' => 'Bank Transfer',
            'type' => 'bank_transfer',
            'description' => 'Bank Transfer.'
        ]);

        PaymentGatewayCredentialField::create([
            'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::BANK_TRANSFER)->value('id'),
            'label' => 'Payment Details',
            'field_name' => 'payment_details',
            'key_type' => PaymentGatewayCredentialFieldKeyType::PUBLIC
        ]);
    }
}
