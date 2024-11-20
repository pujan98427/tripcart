<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PaymentGatewayType;
use App\Models\PaymentGateway;
use Illuminate\Database\Eloquent\Collection;

class PaymentGatewayRepository
{
    public function findAll(): Collection
    {
        return PaymentGateway::query()->with('credentialFields.credential','label')->where('type','!=','bank_transfer')->orderBy('sort_order')->get();
    }

    /**
     * @param string $paymentGateWayType
     * @return PaymentGateway
     */
    public function firstOrFail(string $paymentGateWayType): PaymentGateway
    {
        /** @var PaymentGateway $paymentGateWay */
        $paymentGateWay = PaymentGateway::query()
            ->with(['credentialFields'])
            ->where(['type' => $paymentGateWayType])
            ->firstOrFail();

        return $paymentGateWay;
    }


    public function getUserCredentialsByUserIdAndType(int $agencyId, PaymentGatewayType $type): PaymentGateway
    {
        /** @var PaymentGateway $paymentGateway */
        $paymentGateway = PaymentGateway::query()
            ->whereHas('credentialFields')
            ->whereHas(
                'userCredentials',
                function ($q) use ($agencyId) {
                    $q->where('agency_id', '=', $agencyId);
                }
            )
            ->where('type', '=', $type->value)
            ->first();

        return $paymentGateway;
    }

    public function getUserPaymentGateways(int $userId): Collection
    {
        return PaymentGateway::query()
        ->with('label')
        ->where(function ($query) use ($userId) {
            $query->whereHas('userCredentials', function ($q) use ($userId) {
                    $q->where('user_id', '=', $userId);
                })
                ->orWhere('type', PaymentGatewayType::BOOK_NOW_AND_PAY_LATER);
        })
        ->whereHas('label', function ($query) {
            $query->where('is_active', true);
        })
        ->orderBy('sort_order')
        ->get();
    }
    public function paymentGatewaysWithDefaultTop(int $agencyId,$payment_gateway_id): Collection
    {
        return PaymentGateway::query()
            ->with('label')
            ->where(function ($query) use ($agencyId) {
                $query->whereHas('userCredentials', function ($q) use ($agencyId) {
                        $q->where('agency_id', '=', $agencyId);
                    })
                    ->orWhere('type', PaymentGatewayType::BOOK_NOW_AND_PAY_LATER);
            })
            ->whereHas('label', function ($query) {
                $query->where('is_active', true);
            })
            ->orderByRaw("CASE WHEN id = $payment_gateway_id THEN 0 ELSE sort_order END")
            ->get();
    }
    public function paymentGatewayByType($type)
    {
        return PaymentGateway::query()
            ->with('label')
            ->where('type', $type)
            ->first();
    }
}
