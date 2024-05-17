<?php

namespace App\Jobs\Email;

use App\Models\EmailSequenceEmail;
use App\Models\User;
use App\Models\SequenceEntry;
use App\Services\Email\DelayDatetimeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessSequenceEntriesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     * return @void
     */
    public function __construct(
        public int $resourceId,
        public string $resourceType,
        public int $userId,
        public string $customerName,
        public string $customerEmail,
        public string $paymentProcessor,
        public string $endsOn,
        public string $trip,
        public float $travellerSumAmount,
        public float $extraServiceSumAmount,
        public string $currency
    ){}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = User::where('id', $this->userId)->first();
        $sequence = EmailSequenceEmail::where('user_id', $this->userId)->first();
        if ($sequence->is_active === 0) {
            return;
        }
        $time = now();
        $time = DelayDatetimeService::timestamp($time)
                    ->specifyTime($sequence->trigger_duration)
                    ->generate($sequence->trigger_unit);
        SequenceEntry::create([
            'user_id' => $this->userId,
            'resourceable_type' => $this->resourceType,
            'resourceable_id' => $this->resourceId,
            'customer_details' =>json_encode(
                [
                    'name' => $this->customerName,
                    'email' => $this->customerEmail
                ]
            ),
            'booking_info'=>json_encode(
                [
                    'payment_processor' => $this->paymentProcessor??null,
                    'ends_on' => $this->endsOn??null,
                    'trip' => $this->trip??null,
                    'traveller_sum_amount' => $this->travellerSumAmount??null,
                    'extra_service_sum_amount' => $this->extraServiceSumAmount??null,
                    'currency' => $this->currency??null
                ]
            ),
            'sequence_email_id' => $sequence->id,
            'is_pending' => false,
            'is_executed' => false,
            'execute_at' => $time,
        ]);
    }
}
