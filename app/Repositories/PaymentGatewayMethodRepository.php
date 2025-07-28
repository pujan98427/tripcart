<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\PaymentGatewayType;
use App\Models\BlogPage;
use App\Models\GatewayMethod;
use App\Models\GatewayMethodConset;
use App\Models\Page;
use App\Models\PaymentGateway;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class PaymentGatewayMethodRepository
{
    public function findAll(): Collection
    {
        return GatewayMethod::query()
            ->orderBy('sort_order')
            ->get();
    }
    public function activePaymentGateways(): Collection
    {
        return PaymentGateway::query()
            ->whereNotIn('type', [PaymentGatewayType::CUSTOM_BOOKING_LINK])
            ->with(['consent.termsConditionPage','consent.privacyPolicyPage','label'])
            ->whereHas('label', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('sort_order')
            ->get();
    }
    public function pages(): Collection
    {
        return BlogPage::query()->filterByUserAgency()->get(['title', 'slug']);
    }
    public function consentStore(array $data): bool
    {
        try {
            if (issetVal($data['default_gateway']['type']) && $defaultGateway = PaymentGateway::where('type', $data['default_gateway']['type'])->first()) {
                $default_payment_gateway_id = $defaultGateway->id;
                $terms_condition_page_id = NULL;
                if (issetVal($data['terms_condition_page'], 'slug') && $page = BlogPage::filterByUserAgency()->where('slug', $data['terms_condition_page']['slug'])->first()) {
                    $terms_condition_page_id = $page->id;
                }
                $privacy_policy_page_id = NULL;
                if (issetVal($data['privacy_policy_page'], 'slug') && $page = BlogPage::filterByUserAgency()->where('slug', $data['privacy_policy_page']['slug'])->first()) {
                    $privacy_policy_page_id = $page->id;
                }
                GatewayMethodConset::updateOrCreate(
                    [
                        'agency_id'=>userAgency('id'),
                        'default_payment_gateway_id' => $default_payment_gateway_id
                    ],
                    [
                        'privacy_consent' => $data['privacy_consent'],
                        'gateway_methods' => $data['gateway_methods'],
                        'is_default' => true,
                        'terms_condition_page_id' => $terms_condition_page_id,
                        'privacy_policy_page_id' => $privacy_policy_page_id
                    ]
                );
                GatewayMethodConset::where('default_payment_gateway_id', '!=', $default_payment_gateway_id)->update(['is_default' => false]);
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return false;
        }
    }

    public function arrangement(array $data): bool
    {
        try {
            foreach (array_keys($data) as $slug) {
                if ($gatewayMethod = GatewayMethod::where('slug', $slug)->first()) {
                    $gatewayMethod->update(['sort_order' => $data[$slug]]);
                }
            }
            return true;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return false;
        }
    }
}
