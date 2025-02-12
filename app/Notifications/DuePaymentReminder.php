<?php

namespace App\Notifications;

use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Models\Agency;
use App\Models\EmailSequenceEmail;
use App\Models\EmailSequenceGlobal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DuePaymentReminder extends Notification
{
    use Queueable;

    public $booking;

    /**
     * Create a new notification instance.
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $sequence = $this->getSequence($this->booking);
        if(!$sequence) {
            return (new MailMessage)
                ->subject('Payment Due Reminder')
                ->markdown('mail.due_payment_reminder');
        }
        $content = $this->getContent($sequence, $this->booking);
        $globalSequence = $this->getGlobalSequence($this->booking['agency']['id']);
        return (new MailMessage)
            ->subject($content['formattedSubject'])
            ->markdown('mail.due_payment_reminder', [
                'content' => $content['formattedBody'],
                'agencyName' => $this->booking['agency']['name'],
                'image' => $globalSequence?$globalSequence['image']:null,
                'headerText' => $globalSequence && isset($globalSequence['header_text']) ? $globalSequence['header_text'] : $this->booking['agency']['name'],
                'footerNote' => $globalSequence?$globalSequence['footer_note']:null
            ]);
    }

    public function getSequence($booking)
    {
        return EmailSequenceEmail::whereIn('slug', ['due-payment-reminder'])->where('agency_id', $booking['agency']['id'])->where('is_active', 1)->first();
    }

    public function getGlobalSequence($agencyId){
        if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $agencyId)->first()) {
            return new EmailSequenceGlobalResource($emailSequenceGlobal);
        }
        return null;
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
            '{due_date}' => $booking['departure_date'],
            '{due_amount}' => $due_amount,
            '{site_name}' => $agency?$agency->title:'Tripcart',
            '{account_login}'=>"<a class='font-semibold block text-[rgb(var(--primary-color-100))]' target='_blank' rel='noopener' href='{$loginUrl}'>Login</a>"
        ];

        $keyWordsArray = [
            '{customer_first_name}',
            '{customer_full_name}',
            '{customer_last_name}',
            '{tour_name}',
            '{due_date}',
            '{due_amount}',
            '{site_name}',
            '{account_login}'
        ];

        $keyWordsPlacementArray = [
            $fillUpTable['{customer_first_name}'] ?? 'Customer',
            $fillUpTable['{customer_full_name}'] ?? 'Customer Name',
            $fillUpTable['{customer_last_name}'] ?? 'Name',
            $fillUpTable['{tour_name}'] ?? 'Tour Name',
            $fillUpTable['{due_date}'],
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

        return ['formattedSubject' => $formattedSubject, 'formattedBody' => $emailBody];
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
