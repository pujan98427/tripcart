<?php

namespace Database\Seeders;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Models\Agency;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayCredentialField;
use App\Models\PaymentLabel;
use Illuminate\Database\Seeder;

class GetnetPaymentGateway extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment = [
            'name' => 'Getnet (Chile)',
            'type' => 'getnet',
            'icon' => 'images/payment/getnet.png',
            'payment_label' => 'Credit/Debit Card with Getnet',
            'description' => 'Accept cards through getnet card payment system.',
            'sort_order' => 15,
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
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::GETNET)->value('id'),
                'label' => 'Login',
                'field_name' => 'login',
                'key_type' => PaymentGatewayCredentialFieldKeyType::LOGIN,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::GETNET)->value('id'),
                'label' => 'Secret',
                'field_name' => 'secret',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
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
