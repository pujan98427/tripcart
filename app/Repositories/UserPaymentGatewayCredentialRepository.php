<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\UserPaymentGatewayCredential;

class UserPaymentGatewayCredentialRepository
{
    public function getValueByUserIdAndFieldId(int $userId, int $fieldId): string|null
    {
        return UserPaymentGatewayCredential::query()
            ->where(['user_id' => $userId, 'payment_gateway_credential_field_id' => $fieldId, 'agency_id' => userAgency('id')])
            ->value('value');
    }

    public function storeCredentials(int $userId, int $fieldId, string $value): void
    {
        UserPaymentGatewayCredential::query()->updateOrCreate(
            ['agency_id'=>userAgency('id'), 'payment_gateway_credential_field_id' => $fieldId],
            ['user_id' => $userId, 'value' => $value]
        );
    }

    public function deleteCredentials(int $userId, $fieldId): void
    {
        UserPaymentGatewayCredential::query()
            ->where(['user_id' => $userId,'agency_id'=>userAgency('id'), 'payment_gateway_credential_field_id' => $fieldId])
            ->forceDelete();
    }
}
