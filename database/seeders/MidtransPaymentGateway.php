<?php

namespace Database\Seeders;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Models\Agency;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayCredentialField;
use App\Models\PaymentLabel;
use Illuminate\Database\Seeder;

class MidtransPaymentGateway extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment = [
            'name' => 'Midtrans',
            'type' => 'midtrans',
            'icon' => 'images/payment/midtrans.png',
            'payment_label' => 'Pay with Midtrans',
            'description' => 'Accept payment through Midtrans.',
            'sort_order' => 14,
        ];

        $gateway = PaymentGateway::updateOrCreate(
            ['type'           => $payment['type']],
            [
                'name'        => $payment['name'],
                'icon'        => $payment['icon'],
                'sort_order'  => $payment['sort_order'],
                'description' => $payment['description']
            ]
        );

        foreach (Agency::all() as $agency) {
            PaymentLabel::updateOrCreate(
                ['agency_id' => $agency->id, 'payment_gateway_id' => $gateway->id],
                [
                    'payment_label' => $payment['payment_label'],
                    'is_active' => false,
                ]
            );
        }

        $paymentGatewayCredentialFields = [
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::MIDTRANS)->value('id'),
                'label' => 'Merchant ID',
                'field_name' => 'merchant_id',
                'key_type' => PaymentGatewayCredentialFieldKeyType::MERCHANT_ID,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::MIDTRANS)->value('id'),
                'label' => 'Client Key',
                'field_name' => 'client_key',
                'key_type' => PaymentGatewayCredentialFieldKeyType::CLIENT_KEY,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::MIDTRANS)->value('id'),
                'label' => 'Server Key',
                'field_name' => 'server_key',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SERVER_KEY,
            ],
        ];

        array_walk(
            $paymentGatewayCredentialFields,
            fn($paymentGatewayCredentialField) => PaymentGatewayCredentialField::query()->firstOrCreate(
                $paymentGatewayCredentialField
            )
        );
    }
}
