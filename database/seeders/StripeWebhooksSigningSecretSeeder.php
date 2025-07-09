<?php

namespace Database\Seeders;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use App\Enums\PaymentGatewayType;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayCredentialField;
use Illuminate\Database\Seeder;

class StripeWebhooksSigningSecretSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentGatewayId = PaymentGateway::query()->whereType(PaymentGatewayType::STRIPE)->value('id');

        if (!$paymentGatewayId) {
            return;
        }

        $fieldData = [
            'label' => 'Webhooks Signing Secret',
            'key_type' => PaymentGatewayCredentialFieldKeyType::SECRET,
            'description' => 'This secret is used to confirm that incoming webhooks are genuinely sent by Stripe. It ensures the authenticity and security of Stripe webhook events.',
        ];

        PaymentGatewayCredentialField::updateOrCreate(
            [
                'payment_gateway_id' => $paymentGatewayId,
                'field_name' => 'webhooksSigningSecret',
            ],
            $fieldData
        );
    }
}
