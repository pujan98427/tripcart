<?php

namespace App\Console\Commands;

use App\Models\Agency;
use App\Models\GatewayMethodConset;
use App\Models\PaymentLabel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DefaultMethodConset extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:default-method-conset';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            foreach (Agency::pluck('id')->toArray() as $agencyID) {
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
            }
        } catch (\Exception $e) {
            Log::error(['function'=>'updateMethodConset','message'=>$e->getMessage(),'trace'=>$e->getTraceAsString()]);
        }
    }
}
