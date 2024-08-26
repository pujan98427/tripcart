<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PaymentGatewayType;
use App\Models\PaymentGatewayCredentialField;

class PaymentGatewayCredentialFieldRepository
{
    public function getUserCredentialsByUserIdAType(int $userId, PaymentGatewayType $type)
    {
        return PaymentGatewayCredentialField::query()
            ->with('userPaymentGatewayCredentials')
            ->whereHas(
                'paymentGateway',
                function ($q) use ($type) {
                    $q->where('type', '=', $type);
                }
            )
            ->whereHas(
                'userPaymentGatewayCredentials',
                function ($q) use ($userId) {
                    $q->where('user_id', '=', $userId);
                }
            )
            ->select(['key_type', 'value'])
            ->get();
    }
}
