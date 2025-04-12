<?php

namespace App\Jobs\Email;

use App\Models\Agency;
use App\Models\Booking;
use App\Models\EmailIntegration;
use App\Models\EmailLog;
use App\Models\EmailSequenceEmail;
use App\Models\SequenceEntry;
use App\Services\Email\DelayDateTimeService;
use App\Services\Email\EmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use App\Notifications\DuePaymentReminder;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class DuePaymentReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $bookings = $this->getPendingBookings();
        foreach ($bookings as $index => $booking) {
            if ($booking['isMailSendable']) {
                $delay = now()->addMinutes($index + 2);
                $this->sendDuePaymentReminder($booking, $delay);
            }
        }
    }

    /**
     * Retrieve pending bookings with necessary conditions.
     *
     * @return \Illuminate\Support\Collection
     */
    protected function getPendingBookings()
    {
        return Booking::query()
            ->with(['agency', 'trip', 'travellers', 'trip.defaultImage.image'])
            ->join('booking_travellers', 'bookings.id', '=', 'booking_travellers.booking_id')
            ->select('bookings.*', DB::raw('DATE(starts_at) as start_date'))
            ->where('is_payment_settled', false)
            ->where('deposit_amount', '>', 0)
            ->whereHas('agency', function ($query) {
                $query->where('accept_deposit_payment', true);
            })
            ->limit(50)
            ->get()
            ->map(function ($booking) {
                return $this->formatBookingData($booking);
            });
    }

    /**
     * Format booking data for notification.
     *
     * @param  \App\Models\Booking  $booking
     * @return array
     */
    protected function formatBookingData($booking)
    {
        $remaining_days = $booking->starts_at->isPast() ? 0 : $booking->starts_at->diffInDays(now());
        $due_payment_reminder = $booking->agency->due_payment_reminder;
        $isMailSendable = $remaining_days <= $due_payment_reminder && $remaining_days > 0;
        $traveller = $booking->travellers->first();

        return [
            'id' => $booking->id,
            'isMailSendable' => $isMailSendable,
            'departure_date' => $booking->starts_at->format('M d, Y'),
            'due_amount' => $booking->amount - $booking->paid_amount,
            'traveller' => $traveller ? [
                'name' => "{$traveller->honorific} {$traveller->full_name}",
                'email' => $traveller->email,
            ] : [],
            'tour' => [
                'name' => $booking->trip->name,
            ],
            'agency' => [
                'id' => $booking->agency->id,
                'name' => $booking->agency->title,
            ],
        ];
    }

    /**
     * Send due payment reminder notification.
     *
     * @param  array  $booking
     * @return void
     */
    protected function sendDuePaymentReminder(array $booking, $delay)
    {
        $emailStatus = DB::table('email_status')->where([
            'mailable_id' => $booking['id'],
            'mailable_type' => 'due_payment_reminder'
        ])->first();

        if ($emailStatus) {
            return;
        }

        DB::beginTransaction();

        try {
            DB::table('email_status')->insert([
                'mailable_id' => $booking['id'],
                'mailable_type' => 'due_payment_reminder',
                'sent_at' => now(),
                'email' => $booking['traveller']['email'],
            ]);

            $user = new User();
            $user->email = $booking['traveller']['email'];
            $user->name = $booking['traveller']['name'];
            $agency = Agency::where('id', $booking['agency']['id'])->first();
            $userIntegration = EmailIntegration::select([
                'integration_type', 'sender_name', 'sender_email'
            ])->where('agency_id', $agency->id)->first();
            if ($userIntegration) {
                if ($userIntegration && $userIntegration->integration_type == 'other') {
                    $smtpConfig                           = $agency->smtp;
                    $sender_information['sender_address'] = $userIntegration->sender_email;
                    $encryption = strtolower($smtpConfig->encryption ?? '');
                    $isSsl = $encryption === 'ssl';
                    $port = isset($smtpConfig->port) ? intval($smtpConfig->port) : ($isSsl ? 465 : 587);
                    $smtpTransport = new EsmtpTransport(
                        $smtpConfig->host,
                        $port,
                        $isSsl
                    );
                    $smtpTransport->setUsername($smtpConfig->username);
                    $smtpTransport->setPassword($smtpConfig->password);
                } else {
                    $mail_config = config('travel-sass.secondary_smtp_config');
                    $sender_information['sender_address'] = $mail_config['from_address'];
                    $encryption = strtolower($mail_config['encryption'] ?? '');
                    $isSsl = $encryption === 'ssl';
                    $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);
                    $smtpTransport = new EsmtpTransport(
                        $mail_config['host'],
                        $port,
                        $isSsl
                    );
                    $smtpTransport->setUsername($mail_config['username']);
                    $smtpTransport->setPassword($mail_config['password']);
                }
            }
            $mailer = new Mailer(
                'dynamic_smtp',
                app('view'),
                $smtpTransport,
                app('events')
            );
            Notification::send($user, (new DuePaymentReminder($booking, $sender_information))->delay($delay));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error sending due payment reminder: ' . $e->getMessage());
        }
    }
}
