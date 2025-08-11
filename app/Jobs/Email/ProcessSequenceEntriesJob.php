<?php

namespace App\Jobs\Email;

use App\Models\Booking;
use App\Models\EmailIntegration;
use App\Models\EmailLog;
use Illuminate\Support\Str;
use App\Models\EmailSequenceEmail;
use App\Models\User;
use App\Models\SequenceEntry;
use App\Services\Email\DelayDateTimeService;
use App\Services\Email\EmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessSequenceEntriesJob
{
    use Dispatchable;
    // use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
        public string $startsOn,
        public string $endsOn,
        public array $trip,
        public float $travellerSumAmount,
        public float $extraServiceSumAmount,
        public float $tripRoomSumAmount,
        public float $insuranceAmount,
        public string $currency,
        public $agency
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $user = User::where('id', $this->userId)->first();
            $sequences = EmailSequenceEmail::whereNotIn('slug', ['custom-booking-confirmation', 'due-payment-reminder', 'new-account', 'forgot-password'])->where('agency_id', $user->agency_id)->where('is_active', 1)->get();
            foreach ($sequences as $key => $sequence) {
                $create_sequence = true;
                if ($sequence->is_active === 0) {
                    return;
                }
                $time = now();
                if ($sequence->is_scheduled) {
                    switch ($sequence->trigger_timing) {
                        case 'when-a-tour-is-booked':
                            $time = $this->trip['created_at'];
                            break;
                        case 'before-the-tour-starts':
                            $time = $this->startsOn;
                            break;
                        case 'after-the-tour-ends':
                            $time = $this->endsOn;
                            break;
                        default:
                            $time = now();
                            break;
                    }
                    $time = DelayDateTimeService::timestamp($time)
                        ->specifyTime($sequence->trigger_duration)
                        ->generate(Str::lower(Str::upper($sequence->trigger_unit)));
                } else {
                    if ($sequence->name == "Payment Pending" || $sequence->name == "Abandon Cart") {
                        $create_sequence = false;
                    } else {
                        $time = DelayDateTimeService::timestamp($time)
                            ->specifyTime(1)
                            ->generate('minute');
                    }
                }
                if ($create_sequence) {
                    $sequenceEntry = SequenceEntry::create([
                        'agency_id' => $this->agency->id,
                        'user_id' => $this->userId, // is this needed?
                        'resourceable_type' => $this->resourceType,
                        'resourceable_id' => $this->resourceId,
                        'customer_details' => json_encode(
                            [
                                'name' => $sequence->type == 'admin' ? $user->name : $this->customerName,
                                'email' => $sequence->type == 'admin' ? $user->email : $this->customerEmail
                            ]
                        ),
                        'booking_info' => json_encode(
                            [
                                'payment_processor' => $this->paymentProcessor ?? null,
                                'ends_on' => $this->endsOn ?? null,
                                'trip' => $this->trip ?? null,
                                'traveller_sum_amount' => $this->travellerSumAmount ?? null,
                                'extra_service_sum_amount' => $this->extraServiceSumAmount ?? null,
                                'trip_room_sum_amount' => $this->tripRoomSumAmount ?? null,
                                'insurance_sum_amount' => $this->insuranceAmount ?? null,
                                'currency' => $this->currency ?? null
                            ]
                        ),
                        'sequence_email_id' => $sequence->id,
                        'is_pending' => false,
                        'is_executed' => false,
                        'execute_at' => $time,
                    ]);
                    $emailIntegration = EmailIntegration::where('agency_id', $user->agency_id)->first();
                    if ($emailIntegration && $emailIntegration->integration_type == 'custom') {
                        $formattedEmailContent = EmailTemplateFormattingService::getFormattedEmailContent(
                            $sequenceEntry,
                            $user,
                        );
                        EmailLog::create([
                            'agency_id' => $user->agency_id,
                            'email_sequence_email_id' => $sequence->id,
                            'sequence_entry_id' => $sequenceEntry->id,
                            'subject' => $formattedEmailContent['formattedSubject'],
                            'body' => $formattedEmailContent['formattedBody'],
                        ]);
                    }
                    // if(in_array($sequence->slug,['tour-booked','booking-confirmation'])){
                    //     $this->fireConfirmationEmail($sequenceEntry);
                    // }
                }
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }
    public function fireConfirmationEmail($sequenceEntry)
    {
        try {
            EmailTemplateFormattingService::sendFormattedEmail($sequenceEntry);
            $sequenceEntry->fill([
                'executed_at' => now(),
                'is_pending' => 0,
                'is_executed' => 1
            ])->save();
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            $sequenceEntry->fill([
                'is_pending' => 0
            ])->save();
        }
    }
}
