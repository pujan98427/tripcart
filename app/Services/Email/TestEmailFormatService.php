<?php

namespace App\Services\Email;

use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Mail\TestSequenceEmailFormat;
use App\Models\Agency;
use App\Models\EmailIntegration;
use App\Models\EmailSequenceEmail;
use App\Models\EmailSequenceGlobal;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class TestEmailFormatService
{
    /**
     * Send formatted email
     *
     * @param  EmailSequenceEmail  $email
     * @param  string|null  $testEmail
     * @return void
     */
    public static function sendEmail(EmailSequenceEmail $email, string|null $testEmail): void
    {
        $user = User::select(['id', 'first_name', 'last_name', 'email', 'agency_id'])->where('id', $email->user_id)->first();
        //get email header and footer template
        if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $user->agency_id)->first()) {
            $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
        }else{
            $globalEmailSequence = null;
        }

        $formattedEmailContent = static::parsePersonalization($user, $email);

        static::execute($formattedEmailContent, $user, $testEmail, $globalEmailSequence?->resolve());
    }

    /**
     * Parse personalization to their meaning
     *
     * @param  User  $user
     * @param  EmailSequenceEmail  $email
     * @return array
     */
    private static function parsePersonalization(User $user, EmailSequenceEmail $email): array
    {
        $agency = Agency::whereUserId($user->id)->first();
        $fillUpTable = [
            '{tour_name}' => 'Test tour name',
            '{customer_first_name}' => $user->first_name,
            '{customer_full_name}' => $user->first_name.' ' . $user->last_name,
            '{customer_last_name}' => $user->last_name,
            '{booking_details}' => Blade::render(
                'mail.test-booking-details'
            ),
            '{tour_booked_date}' => now()->format('j M, Y (D)'),
            '{tour_start_date}' => now()->addDay()->format('j M, Y (D)'),
            '{tour_end_date}' => now()->addDays(2)->format('j M, Y (D)'),
            '{site_name}' =>$agency?$agency->title:'Tripcart',
        ];

        $keyWordsArray = [
            '{tour_name}',
            '{customer_first_name}',
            '{customer_full_name}',
            '{customer_last_name}',
            '{booking_details}',
            '{tour_booked_date}',
            '{tour_start_date}',
            '{tour_end_date}',
            '{site_name}',
        ];

        $keyWordsPlacementArray = [
            $fillUpTable['{tour_name}'] ?? 'Tour Name',
            $fillUpTable['{customer_first_name}'] ?? 'Customer',
            $fillUpTable['{customer_full_name}'] ?? 'Customer Name',
            $fillUpTable['{customer_last_name}'] ?? 'Name',
            $fillUpTable['{booking_details}'] ?? 'Booking Details',
            $fillUpTable['{tour_booked_date}'],
            $fillUpTable['{tour_start_date}'],
            $fillUpTable['{tour_end_date}'],
            $fillUpTable['{site_name}']??'Tripcart',
        ];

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
     * Send email to dedicated client
     *
     * @param  array  $formattedEmailContent
     * @param  User  $coach
     * @return void
     */
    private static function execute(array $formattedEmailContent, User $user, string|null $testEmail, $emailSequenceGlobal): void
    {

        $basic_info = [
            'subject' => $formattedEmailContent['formattedSubject'],
            'body' => $formattedEmailContent['formattedBody'],
        ];

        $headerImage = $emailSequenceGlobal?$emailSequenceGlobal['image']:null;
        $footerNote = $emailSequenceGlobal?$emailSequenceGlobal['footer_note']:null;
        $headerText = null;
        $redirectionLink = 'https://tripcart.com';
        $user_name = $user?->first_name . ' ' . $user?->last_name;
        $agency = Agency::where('user_id', $user->id)->first();
        $headerText = $agency->title;
        $redirectionLink = domainToFullURL($agency->custom_domain ?? $agency->sub_domain);
        $sender_information = [
            'user_name' => $user_name,
            'to_email' => $user?->email,
            'from_email' => $user?->email,
            'sender_address' => 'notifications@ontripcart.com',
        ];
        $email_header_footer_setting = [
            'header_image' => $headerImage,
            'footer_note' => $footerNote,
            'header_text' => $headerText,
            'redirection_link' => $redirectionLink,
        ];
        $userIntegration = EmailIntegration::select(['integration_type','sender_name', 'sender_email'])->where('user_id', $user->id)->first();
        if ($userIntegration && $userIntegration->integration_type == 'other') {
            $smtpConfig = $user->smtp;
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
        }else{
            // throw new \Exception("Other smtp integration not found");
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
        // if ($userIntegration && $userIntegration->integration_type == 'other') {
            $mailer = new Mailer(
                'dynamic_smtp',
                app('view'),
                $smtpTransport,
                app('events')
            );
            $mailer->to($testEmail ?? $sender_information['to_email'])
                ->send(new TestSequenceEmailFormat($email_header_footer_setting, $sender_information, $basic_info));
        // }else{
        //     throw new \Exception("Other smtp integration not found");
        // }
    }
}
