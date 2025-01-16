<?php

namespace Database\Seeders;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Models\Agency;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayCredentialField;
use App\Models\PaymentLabel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorizePaymentGateway extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment = [
            'name' => 'Authorize.Net',
            'type' => 'authorize_net',
            'icon' => 'images/payment/authorize_net.png',
            'payment_label' => 'Pay with Authorize.Net',
            'description' => 'Accept credit cards and other payments through Authorize.Net.',
            'sort_order' => 8,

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
            $paymentLabel = PaymentLabel::updateOrCreate(
                ['agency_id' => $agency->id, 'payment_gateway_id' => $gateway->id],
                [
                    'payment_label' => $payment['payment_label'],
                    'is_active' => false,
                ]
            );
        }

        $paymentGatewayCredentialFields = [
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::AUTHORIZE_NET)->value('id'),
                'label' => 'Login ID',
                'field_name' => 'loginId',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PUBLIC,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::AUTHORIZE_NET)->value('id'),
                'label' => 'Transaction Key',
                'field_name' => 'transactionKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::AUTHORIZE_NET)->value('id'),
                'label' => 'Public Client Key',
                'field_name' => 'clientKey',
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
