<?php

namespace Database\Seeders;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayCredentialField;
use Illuminate\Database\Seeder;

class PaymentGatewayCredentialFieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentGatewayCredentialFields = [
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::PAYPAL)->value('id'),
                'label' => 'Client ID',
                'field_name' => 'clientId',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PUBLIC,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::PAYPAL)->value('id'),
                'label' => 'Secret',
                'field_name' => 'secret',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::STRIPE)->value('id'),
                'label' => 'Publishable key',
                'field_name' => 'publishableKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PUBLIC,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::STRIPE)->value('id'),
                'label' => 'Secret key',
                'field_name' => 'secretKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::NABIL_BANK)->value('id'),
                'label' => 'Merchant ID',
                'field_name' => 'merchantId',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::NABIL_BANK)->value('id'),
                'label' => 'Certificate Key',
                'field_name' => 'certificateKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::NABIL_BANK)->value('id'),
                'label' => 'Secret Key',
                'field_name' => 'secretKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
            ]
        ];

        array_walk(
            $paymentGatewayCredentialFields,
            fn($paymentGatewayCredentialField) => PaymentGatewayCredentialField::query()->firstOrCreate(
                $paymentGatewayCredentialField
            )
        );
    }
}
