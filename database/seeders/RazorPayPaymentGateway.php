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

class RazorPayPaymentGateway extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment = [
            'name' => 'Razor Pay',
            'type' => 'razor_pay',
            'icon' => 'images/payment/razor_pay.png',
            'payment_label' => 'Pay with Razor Pay',
            'description' => 'Accept payment through Razor Pay.',
            'sort_order' => 12,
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
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::RAZOR_PAY)->value('id'),
                'label' => 'Key ID',
                'field_name' => 'key_id',
                'key_type' => PaymentGatewayCredentialFieldKeyType::KEY_ID,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::RAZOR_PAY)->value('id'),
                'label' => 'Secret Key',
                'field_name' => 'secret_key',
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
