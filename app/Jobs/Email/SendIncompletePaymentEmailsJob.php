<?php

namespace App\Jobs\Email;

use App\Models\Booking;
use App\Models\EmailSequenceEmail;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\SequenceEntry;
use App\Jobs\Email\ProcessExecuteEmailJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use App\Models\Agency;
use App\Models\User;
use App\Models\EmailIntegration;
use App\Models\EmailLog;
use App\Models\Bookkeeping;
use App\Models\TripPriceCategory;
use App\Models\ExtraServiceItem;
use App\Models\TripRoomSetting;
use App\Services\Email\EmailTemplateFormattingService;
use Illuminate\Support\Facades\Log;

class SendIncompletePaymentEmailsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Handle the job execution.
     */
    public function handle(): void
    {

        \Log::info("Initiating SendIncompletePaymentEmailsJob");
        try{
            // Retrieve payments to process
            $payments = $this->getPaymentEmailsToProcess();

            \Log::info("Retrieved pending payments to process");

            // Exit early if no payments are found
            if ($payments->isEmpty()) {
                \Log::info("No pending payments found to process");
                return;
            }

            foreach ($payments as $payment) {
                \Log::info("Processing payment, id: " . $payment->id);
                $agencyId = Booking::where('id', $payment->booking_id)->value('agency_id');
                // Create sequence entry for admin and customer both along with sending email to them for abandon cart
                $this->createSequenceEntryAndSendEmail($payment, 'admin', $agencyId);
                $this->createSequenceEntryAndSendEmail($payment, 'customer', $agencyId);

                $this->updatePaymentTable($payment);
                \Log::info("SendIncompletePaymentEmailsJob completed for payment, id: " . $payment->id);
            }
        } catch(\Exception $e) {
            Log::error($e->getMessage());
        }

    }

    /**
     * Retrieve payments that need processing.
     *
     * @return Collection
     */
    private function getPaymentEmailsToProcess(): Collection
    {
        $bookNowPayLaterGatewayId = PaymentGateway::where('name', 'Book Now & Pay Later')->value('id');

        return Payment::with(['booking', 'booking.agency', 'booking.agency.user', 'paymentGateway'])
            ->where('status', 'pending')
            ->whereNot('payment_gateway_id', $bookNowPayLaterGatewayId)
            ->where('created_at', '<=', now()->subMinutes(10))
            ->where('is_abandon_cart_email_sent', false)
            ->orderBy('created_at', 'ASC')
            ->get();
    }

    /**
     * Create a new sequence entry for a payment.
     *
     * @param Payment $payment
     * @param EmailSequenceEmail $agencyAbandonCartEmail
     */
    private function createNewSequenceEntry(Payment $payment, EmailSequenceEmail $agencyAbandonCartEmail)
    {
        \Log::info("Creating new sequence entry for payment, id: " . $payment->id);
        // Retrieving data required to create sequence entry
        $booking = $payment->booking;
        $agency = $booking->agency;
        $user = $agency->user;
        $paymentGateway = $payment->paymentGateway;
        $trip = $booking->trip;
        $endsOn = Carbon::parse($booking->starts_at);
        if (strtolower($trip->duration_type) === 'day') {
            $endsOn->addDays($trip->duration_value_day - 1);
        } else {
            $endsOn->addHours($trip->duration_value_day - 1);
        }

        $travellerSumAmount = 0;
        $extraServiceSumAmount = 0;
        $tripRoomSumAmount = 0;
        $booking->bookkeepings->each(function (Bookkeeping $b) use (&$travellerSumAmount, &$extraServiceSumAmount, &$tripRoomSumAmount) {
            if ($b->accountable_type === TripPriceCategory::class) {
                $travellerSumAmount += $b->quantity * $b->base_price;
            }

            if ($b->accountable_type === ExtraServiceItem::class) {
                $extraServiceSumAmount +=  $b->quantity * $b->base_price;
            }
            if ($b->accountable_type === TripRoomSetting::class) {
                $tripRoomSumAmount +=  $b->quantity * $b->base_price;
            }
        });

        \Log::info("Retrieved data required to create sequence entry");
        try{
            if(isset($booking) && isset($agency) && isset($user) && isset($paymentGateway) && isset($trip) &&isset($endsOn) && isset($travellerSumAmount) && isset($extraServiceSumAmount) && isset($tripRoomSumAmount)){
                \Log::info("Creating sequence entry after the data retrieved");
                $sequenceEntry = SequenceEntry::create([
                    'agency_id' => $booking->agency_id,
                    'user_id' => $agency->user_id,
                    'resourceable_type' => Booking::class,
                    'resourceable_id' => $payment->booking_id,
                    'customer_details' => json_encode(
                            [
                                'name' => $agencyAbandonCartEmail->type=='admin'?$user->name:$booking->travellers->first()->full_name,
                                'email' => $agencyAbandonCartEmail->type=='admin'?$user->email:$booking->travellers->first()->email
                            ]
                        ),
                    'booking_info' => json_encode(
                            [
                                'payment_processor' => $paymentGateway->name??null,
                                'ends_on' => $endsOn??null,
                                'trip' => $trip??null,
                                'traveller_sum_amount' => $travellerSumAmount??null,
                                'extra_service_sum_amount' => $extraServiceSumAmount??null,
                                'trip_room_sum_amount' => $tripRoomSumAmount??null,
                                'currency' => $agency->currency??null
                            ]
                        ),
                    'sequence_email_id' => $agencyAbandonCartEmail->id,
                    'is_pending' => true,
                    'is_executed' => false,
                    'execute_at' => now()->addMinutes(10),
                ]);
                \Log::info("Sequence entry created after the data retrieved, id: " . $sequenceEntry->id);
                ProcessExecuteEmailJob::dispatch($sequenceEntry);
                return $sequenceEntry;
            }
        } catch(\Exception $e) {
            Log::error($e->getMessage());
            return null;
        }

    }

    private function createSequenceEntryAndSendEmail(Payment $payment, $emailType, $agencyId): void
    {
        \Log::info("Creating sequence entry and sending email for payment, id: " . $payment->id);
        $agencyAbandonCartEmail = EmailSequenceEmail::where('agency_id', $agencyId)
                ->whereIn('name', ['Abandon Cart', 'Payment Pending'])
                ->where('type', $emailType)
                ->where('is_active', 1)
                ->first();
        if ($agencyAbandonCartEmail) {
            \Log::info("Found agency abandon cart email, id: " . $agencyAbandonCartEmail->id);
            $sequenceEntry = SequenceEntry::where('resourceable_type', Booking::class)
                ->where('resourceable_id', $payment->booking_id)
                ->where('sequence_email_id', $agencyAbandonCartEmail->id)
                ->where('is_executed', false)
                ->first();

            if ($sequenceEntry) {
                \Log::info("Found sequence entry, id: " . $sequenceEntry->id);
                // Dispatch the job to process the sequence entry
                ProcessExecuteEmailJob::dispatch($sequenceEntry);
            } else {
                \Log::info("Creating new sequence entry");
                $sequenceEntry = $this->createNewSequenceEntry($payment, $agencyAbandonCartEmail);
            }
            \Log::info("Sequence entry created, id: " . $sequenceEntry->id);
            // Save the entry to email logs for Tripcart mailer
            if($sequenceEntry){
                \Log::info("Saving entry to email logs for sequence entry, id: " . $sequenceEntry->id);
                $agency = Agency::where('id', $agencyId)->first();
                $user = User::where('id', $agency->user_id)->first();
                $emailIntegration = EmailIntegration::where('agency_id', $user->agency_id)->first();
                if($emailIntegration && $emailIntegration->integration_type == 'custom'){
                    $formattedEmailContent = EmailTemplateFormattingService::getFormattedEmailContent(
                        $sequenceEntry,
                        $user,
                    );
                    EmailLog::create([
                        'agency_id' => $user->agency_id,
                        'email_sequence_email_id' => $agencyAbandonCartEmail->id,
                        'sequence_entry_id' => $sequenceEntry->id,
                        'subject' => $formattedEmailContent['formattedSubject'],
                        'body' => $formattedEmailContent['formattedBody'],
                    ]);
                }  
            }
        }
    }

    /**
     * Update the payment table with the abandon cart email sent status.
     *
     * @param Payment $payment
     */
    private function updatePaymentTable(Payment $payment)
    {
        \Log::info("Updating payment table for payment: " . $payment->id);
        $payment->update([
            'is_abandon_cart_email_sent' => true,
            'abandon_cart_email_sent_at' => now(),
        ]);
    }
}
