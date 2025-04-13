<?php

namespace App\Jobs\Email;

use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\EmailIntegration;
use App\Models\EmailLog;
use App\Models\EmailSequenceEmail;
use App\Models\EmailSequenceGlobal;
use App\Models\SequenceEntry;
use App\Services\Email\DelayDateTimeService;
use App\Services\Email\EmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use App\Mail\DuePaymentReminder;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use DOMDocument;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Mailer;
use Illuminate\Container\Container;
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
            $mailer->setContainer(app(Container::class));
            $sequence = $this->getSequence($booking);
            if($sequence) {
                $content = $this->getContent($sequence, $booking);
                $email_header_footer_setting = [
                    'header_image'     => null,
                    'header_text'      => $agency->title,
                    'footer_note'      => null,
                    'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                ];
                $globalEmailSequence = null;

                if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $agency->id)->with('galleries')->first()) {
                    $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
                    $globalEmailSequence = $globalEmailSequence->resolve();
                }
                $headerImage = $globalEmailSequence ? $globalEmailSequence['image'] : null;
                $footerNote  = $globalEmailSequence ? $globalEmailSequence['footer_note'] : $agency->title;

                $email_header_footer_setting = [
                    'header_image'     => $headerImage,
                    'header_text'      => $agency->title,
                    'footer_note'      => $footerNote,
                    'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                ];
                $sender_information['to_email'] = $user->email;
                $sender_information['user_name'] = $userIntegration->sender_name;
                $sender_information['from_email'] = $userIntegration->sender_email;
                $mailer->to($user->email)->send(new DuePaymentReminder($agency, $sender_information, $content, $email_header_footer_setting));
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error sending due payment reminder: ' . $e->getMessage());
        }
    }

    public function getSequence($booking)
    {
        return EmailSequenceEmail::whereIn('slug', ['due-payment-reminder'])->where('agency_id', $booking['agency']['id'])->where('is_active', 1)->first();
    }

    public function getContent($sequence, $booking)
    {
        $clientName = static::resolveClientName($booking);
        $due_amount = $booking?$booking['due_amount']:null;
        $agency = Agency::with('seo')->find($booking['agency']['id']);
        $loginUrl = static::loginUrl($agency);
        $fillUpTable = [
            '{customer_first_name}' => $clientName['first_name'],
            '{customer_full_name}' => $clientName['full_name'],
            '{customer_last_name}' => $clientName['last_name'],
            '{tour_name}' => $booking['tour']['name'],
            '{payment_due_date}' => $booking['departure_date'],
            '{due_amount}' => $due_amount,
            '{site_name}' => $agency?$agency->title:'Tripcart',
            '{account_login}'=>"<a class='font-semibold block text-[rgb(var(--primary-color-100))]' target='_blank' rel='noopener' href='{$loginUrl}'>Login</a>"
        ];

        $keyWordsArray = [
            '{customer_first_name}',
            '{customer_full_name}',
            '{customer_last_name}',
            '{tour_name}',
            '{payment_due_date}',
            '{due_amount}',
            '{site_name}',
            '{account_login}'
        ];

        $keyWordsPlacementArray = [
            $fillUpTable['{customer_first_name}'] ?? 'Customer',
            $fillUpTable['{customer_full_name}'] ?? 'Customer Name',
            $fillUpTable['{customer_last_name}'] ?? 'Name',
            $fillUpTable['{tour_name}'] ?? 'Tour Name',
            $fillUpTable['{payment_due_date}'],
            $fillUpTable['{due_amount}'],
            $fillUpTable['{site_name}']??'Tripcart',
            $fillUpTable['{account_login}']
        ];

        $email = EmailSequenceEmail::where('id', $sequence->id)->first();

        $formattedSubject = str_replace(
            $keyWordsArray,
            $keyWordsPlacementArray,
            $email->subject
        );

        $formattedBody = str_replace(
            $keyWordsArray,
            $keyWordsPlacementArray,
            $email->body
        );

        $emailBody = str_ireplace('<p><br></p>', '', $formattedBody);
        $emailBody = str_ireplace("<p>", "<p class='mt-4 mb-0 pb-0'>", $emailBody);
        return ['formattedSubject' => $formattedSubject, 'formattedBody' => $this->adjustEmailBodyHTML($emailBody)];
    }

    private function adjustEmailBodyHTML(string $emailBody): string
    {
        // Use DOMDocument to manipulate the HTML content
        $dom = new DOMDocument();
        libxml_use_internal_errors(true); // Suppress warnings for invalid HTML
        $dom->loadHTML('<?xml encoding="UTF-8">' . $emailBody); // Load with UTF-8 encoding
        libxml_clear_errors();

        // Adjust the margin of <p> tags
        $this->adjustParagraphMargins($dom);

        // Get the modified body HTML
        $body = $dom->getElementsByTagName('body')->item(0);
        $body = $body ? $dom->saveHTML($body) : $emailBody;

        // Wrap the body in a styled container
        $body = str_ireplace("<body>", '<div class="p-8 bg-white border-base-30 rounded-lg">', $body);
        return str_ireplace("</body>", '</div>', $body);
    }

    private function adjustParagraphMargins(DOMDocument $dom): void
    {
        $paragraphs = $dom->getElementsByTagName('p');
        $totalParagraphs = $paragraphs->length;

        if ($totalParagraphs > 0) {
            $this->applyMarginStyle($paragraphs->item($totalParagraphs - 1), 'margin-top: 0;');
        }

        if ($totalParagraphs > 1) {
            $this->applyMarginStyle($paragraphs->item($totalParagraphs - 2), 'margin-bottom: 0;');
        }
    }

    /**
     * Apply a margin style to a <p> element.
     *
     * @param DOMElement $element
     * @param string $style
     * @return void
     */
    private function applyMarginStyle($element, string $style): void
    {
        if ($element) {
            $existingStyle = $element->getAttribute('style');
            $element->setAttribute('style', trim($existingStyle . ' ' . $style));
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }

    public static function resolveClientName($booking): array
    {
        $split_name = ['first_name' => '', 'last_name' => ''];
        $decodedClientDetails = $booking['traveller'];
        $clientFullName = $decodedClientDetails['name'];

        if ($clientFullName !== '') {
            $split_name = static::split_name($clientFullName);
        }

        return ['full_name' => $clientFullName, 'first_name' => $split_name['first_name'], 'last_name' => $split_name['last_name']];
    }

    private static function split_name($name): array
    {
        $name = trim($name);
        $last_name = (!str_contains($name, ' ')) ? '' : preg_replace('#.*\s([\w-]*)$#', '$1', $name);
        $first_name = trim(preg_replace('#' . preg_quote($last_name, '#') . '#', '', $name));
        return ['first_name' => $first_name, 'last_name' => $last_name];
    }

    private static function loginUrl($agency): string
    {
        try {
            if ($agency->has_custom_domain) {
                return $agency->custom_domain.'/'.$agency->seo?->client_account;
            }
            $subdomainHostingUrl = config('travel-sass.subdomain_hosting_url');
            $parsedUrl = parse_url($subdomainHostingUrl);
            if (!isset($parsedUrl['scheme'], $parsedUrl['host'])) {
                return '';
            }
            return sprintf('%s://%s.%s', $parsedUrl['scheme'], $agency->domain, $parsedUrl['host']).'/'.$agency->seo?->client_account;
        } catch (\Exception $e) {
            return '';
        }
    }
}
