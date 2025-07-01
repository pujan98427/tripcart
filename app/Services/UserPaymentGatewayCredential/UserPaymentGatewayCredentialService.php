<?php

declare(strict_types = 1);

namespace App\Services\UserPaymentGatewayCredential;

use App\Models\GatewayMethodConset;
use App\Models\Payment\StripeMethods;
use App\Models\PaymentGateway;
use App\Models\PaymentLabel;
use App\Repositories\AgencyRepository;
use App\Repositories\PaymentGatewayRepository;
use App\Repositories\UserPaymentGatewayCredentialRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;

class UserPaymentGatewayCredentialService
{
    public function __construct(
        private readonly PaymentGatewayRepository $paymentGatewayRepository,
        private readonly UserPaymentGatewayCredentialRepository $userPaymentGatewayCredentialRepository,
        private readonly AgencyRepository $agencyRepository,
    ) {
    }

    public function getCredentials(string $paymentGatewayType): Collection
    {
        $paymentGateway = $this->paymentGatewayRepository->firstOrFail($paymentGatewayType);
        $paymentGatewayCredentials = collect();
        $paymentGateway->credentialFields()->each(function ($credentialField) use ($paymentGatewayCredentials) {
            $value = $this->userPaymentGatewayCredentialRepository->getValueByUserIdAndFieldId(
                auth()->id(),
                $credentialField->id
            );
            $paymentGatewayCredentials->push(
                collect([
                    'payment_gateway_credential_field_id' => $credentialField->id,
                    'label' => $credentialField->label,
                    'key_type' => $credentialField->key_type,
                    'field_name' => $credentialField->field_name,
                    'value' => $value ? Crypt::decryptString($value) : $value,
                ])
            );
        });

        return $paymentGatewayCredentials;
    }

    public function storeCredentials(string $paymentGatewayType, array $credentials): void
    {
        $paymentGateway = $this->paymentGatewayRepository->firstOrFail($paymentGatewayType);

        $paymentGateway->credentialFields()->each(
            function ($credentialField) use ($credentials, $paymentGatewayType) {
                $fieldName = $credentialField->field_name;
                if (array_key_exists($fieldName, $credentials) && $credentialFieldValue = $credentials[$fieldName]) {
                    if($paymentGatewayType==="bank_transfer"){
                        $this->userPaymentGatewayCredentialRepository->storeCredentials(
                            auth()->id(),
                            $credentialField->id,
                            json_encode($credentialFieldValue)
                        );
                    }else{
                        $this->userPaymentGatewayCredentialRepository->storeCredentials(
                            auth()->id(),
                            $credentialField->id,
                            Crypt::encryptString($credentialFieldValue)
                        );
                    }
                }
            }
        );
    }

    public function updatePaymentLabel(string $paymentGatewayType, string $paymentLabel): void
    {
        if($gateway = PaymentGateway::where(['type' => $paymentGatewayType])->first()){
            PaymentLabel::updateOrCreate(
                ['payment_gateway_id'=>$gateway->id,'agency_id'=>userAgency('id')],
                ['payment_label'=>$paymentLabel]
            );
        }
    }

    public function updateStripeMethods(array $paymentMethods=[]): void
    {
        StripeMethods::updateOrCreate(
            ['agency_id'=>userAgency('id')],
            ['types'=>$paymentMethods]
        );
    }

    public function deleteCredentials(string $paymentGatewayType): void
    {
        $paymentGateway = $this->paymentGatewayRepository->firstOrFail($paymentGatewayType);

        $paymentGateway->credentialFields()->each(
            function ($credentialField) {
                $userId = auth()->id();
                $this->userPaymentGatewayCredentialRepository->deleteCredentials($userId, $credentialField->id);
            }
        );
    }

    public function getPaymentGateways(): \Illuminate\Database\Eloquent\Collection
    {
        $agency = $this->agencyRepository->findByDomain();
        return $this->paymentGatewayRepository->getUserPaymentGateways($agency->user_id);
    }

    public function paymentGatewaysWithDefaultTop($payment_gateway_id): \Illuminate\Database\Eloquent\Collection
    {
        $agency = $this->agencyRepository->findByDomain();
        return $this->paymentGatewayRepository->paymentGatewaysWithDefaultTop($agency->id,$payment_gateway_id);
    }
    public function defaultConsent()
    {
        return GatewayMethodConset::query()->filterByAgency()->with(['termsConditionPage'=>function($query){
            $query->select('id','title','slug');
        },'privacyPolicyPage'=>function($query){
            $query->select('id','title','slug');
        }])->where('is_default', true)
        ->select('default_payment_gateway_id as payment_gateway_id','privacy_consent','terms_condition_page_id','privacy_policy_page_id')
        ->first();
    }
}
