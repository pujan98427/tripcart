<?php

declare(strict_types = 1);

namespace App\Services\PaymentGateway;

use App\Enums\PaymentGatewayType;
use App\Mail\RequestPaymentGateway;
use App\Models\Agency;
use App\Models\GatewayMethodConset;
use App\Models\Payment\StripeMethods;
use App\Models\PaymentGateway;
use App\Models\PaymentLabel;
use App\Repositories\PaymentGatewayRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentGatewayService
{
    public function __construct(private readonly PaymentGatewayRepository $paymentGatewayRepository)
    {
    }

    public function findAll(): Collection
    {
        return $this->paymentGatewayRepository->findAll();
    }

    public function findAllWithStripeMethods()
    {
        return StripeMethods::where('agency_id', userAgency('id'))->first()?->types??[];
    }

    public function sendRequestPaymentGatewayMail(array $request): bool
    {
        try {
            $request['agency'] = userAgency();
            foreach(['hello@raushanjaiswal.com','nabinjaiswal@gmail.com','support@tripcart.com'] as $recipient){
                Mail::to($recipient)->queue(new RequestPaymentGateway($request));
            }

            return true;
        } catch (\Exception $exception) {
            Log::channel('mail')->error($exception);

            return false;
        }
    }
    public function updateStatus($type){
        try {
            $paymentGateway =  $this->paymentGatewayRepository->paymentGatewayByType($type);
            if ($paymentGateway) {
                PaymentLabel::updateOrCreate(
                    [
                        'payment_gateway_id' => $paymentGateway->id,
                        'agency_id' => userAgency('id')
                    ],
                    [
                        'is_active' => request('is_active'),
                    ]
                );
            }
            $this->updateMethodConset();
            return $paymentGateway->refresh();
        } catch (\Exception $e) {
        }
    }
    public function updateMethodConset()
    {
        try {
            $agencyID = userAgency('id');
            $paymentLabel = PaymentLabel::active()->whereHas('paymentGateway')->where('agency_id', $agencyID);
            $countQuery= clone $paymentLabel;
            $activePaymentLabel = clone $paymentLabel;
            if ($countQuery->count() === 1 && $activePayment = $activePaymentLabel->first()) {
                $paymentID = $activePayment->payment_gateway_id;
                GatewayMethodConset::query()->where('agency_id', $agencyID)->update(['is_default' => false]);
                if(GatewayMethodConset::where(['default_payment_gateway_id'=> $paymentID,'agency_id'=>$agencyID])->exists()){
                    GatewayMethodConset::where(['default_payment_gateway_id'=> $paymentID,'agency_id'=>$agencyID])->latest()->first()->update(['is_default' => true]);
                }else{
                    GatewayMethodConset::create([
                        'default_payment_gateway_id'=> $paymentID,'agency_id'=>$agencyID, 'is_default' => true,
                        'gateway_methods'=>[],'privacy_consent'=>'I agree to'
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error(['function'=>'updateMethodConset','message'=>$e->getMessage(),'trace'=>$e->getTraceAsString()]);
        }
    }
}
