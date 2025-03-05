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

class GlobalImePaymentGateway extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment = [
            'name' => 'Global IME',
            'type' => 'global_ime',
            'icon' => 'images/payment/global_ime.png',
            'payment_label' => 'Pay with Global IME',
            'description' => 'Accept payment through Global IME.',
            'sort_order' => 11,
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
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::GLOBAL_IME)->value('id'),
                'label' => 'PAP Info',
                'field_name' => 'pap_info',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PAP_INFO,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::GLOBAL_IME)->value('id'),
                'label' => 'Opr Key',
                'field_name' => 'opr_key',
                'key_type' => PaymentGatewayCredentialFieldKeyType::OPR_KEY,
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
