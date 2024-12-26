<?php

namespace App\Jobs\Email;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\PaymentGateway;
use App\Models\Payment;

class UpdatePaymentStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $bookNowPayLaterGateway = PaymentGateway::where('name', 'Book Now & Pay Later')->first();
        if($bookNowPayLaterGateway){
            $bookNowPayLaterGatewayId = $bookNowPayLaterGateway->id;
            $incompletePayments = Payment::whereNotIn('status',['completed', 'pending'])
            ->whereNot('payment_gateway_id', $bookNowPayLaterGatewayId)
            ->where('created_at', '<', now()->subMinutes(10))
            ->get();
            // cancelled status is also being updated as pending
            
            foreach ($incompletePayments as $payment) {
                $payment->update(['status' => 'pending']);
            }
        } else{
            \Log::info('Book Now & Pay Later payment gateway not found.');
        }
    }
}
