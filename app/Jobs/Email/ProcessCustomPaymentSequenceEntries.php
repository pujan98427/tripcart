<?php

namespace App\Jobs\Email;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use App\Models\EmailSequenceEmail;
use App\Services\Email\DelayDateTimeService;
use App\Models\SequenceEntry;
use App\Models\EmailIntegration;
use App\Services\Email\EmailTemplateFormattingService;
use App\Models\EmailLog;
use Carbon\Carbon;

class ProcessCustomPaymentSequenceEntries
{
    use Dispatchable;

    /**
     * The type of the sequence entry.
     *
     * @var string
     */
    protected string $type;

    /**
     * The payment information.
     *
     * @var mixed
     */
    protected mixed $payment;

    /**
     * The source of the sequence entry.
     *
     * @var mixed
     */
    protected mixed $source;

    /**
     * The traveller of the sequence entry.
     *
     * @var mixed
     */
    protected mixed $traveller;

    /**
     * Create a new job instance.
     *
     * @param string $type
     * @param mixed $payment
     * @param mixed $source
     * @param mixed $traveller
     */
    public function __construct(string $type, mixed $payment, mixed $source, mixed $traveller)
    {
        $this->type = $type;
        $this->payment = $payment;
        $this->source = $source;
        $this->traveller = $traveller;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $sequences = EmailSequenceEmail::with('user')->whereIn('name', ['Custom Booking Confirmation'])->where('agency_id', $this->payment->agency_id)->where('is_active', 1)->get();
        foreach ($sequences as $key => $sequence) {
            $create_sequence = true;
            if ($sequence->is_active === 0) {
                return;
            }
            $time = DelayDateTimeService::timestamp(now())->specifyTime($key+1)->generate('minute');
            if ($create_sequence) {
                $extraBookingInfo = [];
                if ($this->type == 'booking') {
                    $extraBookingInfo['trip'] = $this->source->trip ? [
                        'type' => $this->source->trip->type,
                        'name' => $this->source->trip->name,
                    ] : [];
                }
                if (isset($this->source->payment_type)) {
                    if ($this->source->payment_type == 0) {
                        $extraBookingInfo['rate'] = $this->source->price / $this->source->max_travelers;
                        $extraBookingInfo['traveler_size'] = $this->source->max_travelers;
                    } else if ($this->source->payment_type == 1) {
                        $extraBookingInfo['rate'] = $this->source->price;
                        $extraBookingInfo['traveler_size'] = 1;
                    }
                    if ($this->source->start_at && $this->source->end_at) {
                        $startDate = Carbon::parse($this->source->start_at);
                        $endDate = Carbon::parse($this->source->end_at);
                        $extraBookingInfo['duration'] = $startDate->diffInDays($endDate) + 1;
                    } else {
                        $extraBookingInfo['duration'] = '';
                    }
                } else {
                    $extraBookingInfo['rate'] = $this->source->price;
                    $extraBookingInfo['traveler_size'] = 1;
                }
                $customerDetails = [];
                if ($sequence->type == 'admin') {
                    $customerDetails = [
                        'name' => $sequence->user->name ?? '',
                        'email' => $sequence->user->email ?? ''
                    ];
                } else {
                    $customerDetails = [
                        'name' => $this->traveller->first_name . " " . $this->traveller->last_name,
                        'email' => $this->traveller->email
                    ];
                }
                $sequenceEntry = SequenceEntry::create([
                    'agency_id' => $this->payment->agency_id,
                    'user_id' => $sequence->user_id,
                    'resourceable_type' => $this->payment::class,
                    'resourceable_id' => $this->payment->id,
                    'customer_details' => json_encode($customerDetails),
                    'booking_info' => json_encode(
                        [
                            'payment_processor' => $this->payment->paymentGateway->name ?? null,
                            'currency' => $this->payment->currency ?? null,
                            'amount' => $this->payment->amount ?? null,
                            'status' => $this->payment->status ?? null,
                            'booked_at' => $this->payment->created_at->format('j M, Y (D)') ?? null,
                            'lead_traveler' => $this->source->leadTraveler ? [
                                'name' => $this->source->leadTraveler->first_name . " " . $this->source->leadTraveler->last_name,
                                'email' => $this->source->leadTraveler->email,
                                'phone_number' => $this->source->leadTraveler->phone_number ?? null
                            ] : [],
                            'general_traveler' => $this->traveller ? [
                                'name' => $this->traveller->first_name . " " . $this->traveller->last_name,
                                'email' => $this->traveller->email,
                                'notes' => $this->traveller->notes
                            ] : [],
                            'order_no' => $this->payment->id,
                            'sequenceEmailType' => $sequence->type,
                            'booking_title' => $this->source->title
                        ] + $extraBookingInfo
                    ),
                    'sequence_email_id' => $sequence->id,
                    'is_pending' => false,
                    'is_executed' => false,
                    'execute_at' => $time,
                ]);
                $emailIntegration = EmailIntegration::where('agency_id', $this->payment->agency_id)->first();
                if ($emailIntegration && $emailIntegration->integration_type == 'custom') {
                    $formattedEmailContent = EmailTemplateFormattingService::getFormattedEmailContent(
                        $sequenceEntry,
                        $sequence->user,
                    );
                    EmailLog::create([
                        'agency_id' => $this->payment->agency_id,
                        'email_sequence_email_id' => $sequence->id,
                        'sequence_entry_id' => $sequenceEntry->id,
                        'subject' => $formattedEmailContent['formattedSubject'],
                        'body' => $formattedEmailContent['formattedBody'],
                    ]);
                }
            }
        }
    }
}
