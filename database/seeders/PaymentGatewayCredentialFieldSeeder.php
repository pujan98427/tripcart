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
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::CYBERSOURCE)->value('id'),
                'label' => 'Profile ID',
                'field_name' => 'profileId',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PROFILE_ID
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::CYBERSOURCE)->value('id'),
                'label' => 'Access Key',
                'field_name' => 'accessKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::PUBLIC
            ],
            [
                'payment_gateway_id' => PaymentGateway::query()->whereType(PaymentGatewayType::CYBERSOURCE)->value('id'),
                'label' => 'Secret key',
                'field_name' => 'secretKey',
                'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET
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
            ],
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
