<?php

namespace Database\Seeders;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Models\Agency;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayCredentialField;
use App\Models\PaymentLabel;
use Illuminate\Database\Seeder;

class HimalayanBankPaymentGateway extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment = [
            'name' => 'Himalayan Bank',
            'type' => 'himalayan_bank',
            'icon' => 'images/payment/himalayan_bank.png',
            'payment_label' => 'Credit/Debit Card with Himalayan Bank',
            'description' => 'Accept cards through himalayan bank card payment system.',
            'sort_order' => 9,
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
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::HIMALAYAN_BANK)->value('id'),
                'label' => 'API Key',
                'field_name' => 'apikey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::API_KEY,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::HIMALAYAN_BANK)->value('id'),
                'label' => 'Office ID',
                'field_name' => 'officeId',
                'key_type' => PaymentGatewayCredentialFieldKeyType::OFFICE_ID,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::HIMALAYAN_BANK)->value('id'),
                'label' => 'Encryption Key ID',
                'field_name' => 'encryptionKeyId',
                'key_type' => PaymentGatewayCredentialFieldKeyType::ENCRYPTION_KEY_ID,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::HIMALAYAN_BANK)->value('id'),
                'label' => 'Merchant Signing Private Key',
                'field_name' => 'merchantSigningPrivateKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::MERCHANT_SIGNING_PRIVATE_KEY,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::HIMALAYAN_BANK)->value('id'),
                'label' => 'Merchant Decryption Private Key',
                'field_name' => 'merchantDecryptionPrivateKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::MERCHANT_DECRYPTION_PRIVATE_KEY,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::HIMALAYAN_BANK)->value('id'),
                'label' => 'Paco Signing Public Key',
                'field_name' => 'pacoSigningPublicKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PACO_SIGNING_PUBLIC_KEY,
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::HIMALAYAN_BANK)->value('id'),
                'label' => 'Paco Encryption Public Key',
                'field_name' => 'pacoEncryptionPublicKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PACO_ENCRYPTION_PUBLIC_KEY,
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
