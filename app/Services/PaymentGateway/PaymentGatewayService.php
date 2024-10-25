<?php

declare(strict_types = 1);

namespace App\Services\PaymentGateway;

use App\Mail\RequestPaymentGateway;
use App\Models\Agency;
use App\Models\GatewayMethodConset;
use App\Models\PaymentGateway;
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
                $paymentGateway->is_active = !$paymentGateway->is_active;
                $paymentGateway->save();
            }
            $this->updateMethodConset();
            return $paymentGateway->refresh();
        } catch (\Exception $e) {
        }
    }
    public function updateMethodConset()
    {
        try {
            $activeGateway = PaymentGateway::active()->first();
            if ($activeGateway && PaymentGateway::active()->count() === 1) {
                // Set all method consents as non-default
                GatewayMethodConset::query()->update(['is_default' => false]);
                Agency::pluck('id')->each(function ($id) use ($activeGateway) {
                    if(GatewayMethodConset::where(['default_payment_gateway_id'=> $activeGateway->id,'agency_id'=>$id])->first()){
                        GatewayMethodConset::where(['default_payment_gateway_id'=> $activeGateway->id,'agency_id'=>$id])->update(['is_default' => true]);
                    }else{
                        GatewayMethodConset::create([
                            'default_payment_gateway_id'=> $activeGateway->id,'agency_id'=>$id, 'is_default' => true,
                            'gateway_methods'=>[],'privacy_consent'=>'I agree to'
                        ]);
                    }
                });
            }
        } catch (\Exception $e) {
            // Log or handle exception if needed
        }
    }
}
