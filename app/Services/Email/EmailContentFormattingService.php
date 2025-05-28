<?php

namespace App\Services\Email;

use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Mail\MasterEmailFormat;
use App\Models\CustomFormSetting;
use App\Models\EmailIntegration;
use App\Models\EmailSequenceGlobal;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
class EmailContentFormattingService
{
    private static array $email_header_footer_setting;

    /**
     * Formats the email subject by replacing placeholders with actual data.
     *
     * @param  array|CustomFormSetting  $mailSetting  Configuration settings for the email, including subject template.
     * @param                         $name
     * @param  bool  $isForAdmin
     * @return string The formatted email subject.
     */
    public static function formatEmailSubject(
        CustomFormSetting|array $mailSetting,
        $name,
        bool $isForAdmin = false
    ): string {
        $emailSubjectTemplate = $isForAdmin ? $mailSetting['admin_notification_subject'] : $mailSetting['email_subject'];
        $nameParts            = explode(' ', $name);

        return self::replacePlaceholders($emailSubjectTemplate ?? "General Inquiry Form", [
            '{full_name}'  => $name,
            '{first_name}' => $nameParts[0] ?? '',
            '{last_name}'  => $nameParts[count($nameParts) - 1] ?? '',
        ]);
    }

    /**
     * Formats the email message by replacing placeholders with actual data and generating the inquiry content.
     *
     * @param  array  $mailSetting  Configuration settings for the email, including message template.
     * @param  array  $mailData  Data related to the email, such as recipient's name and other details.
     * @return string The formatted email message.
     */
    public static function formatEmailMessage($mailSetting, $mailData, $customFormFields): string
    {
        $emailMessageTemplate = $mailSetting['email_message'];
        if (empty($emailMessageTemplate)) {
            return '';
        }
        $name      = $mailData['name'] ?? '';
        $nameParts = explode(' ', $name);

        $inquiryContent = self::generateInquiryContent($mailData, $customFormFields);

        $emailMessage = self::replacePlaceholders($emailMessageTemplate, [
            '{full_name}'       => $name,
            '{first_name}'      => $nameParts[0] ?? '',
            '{last_name}'       => $nameParts[count($nameParts) - 1] ?? '',
            '{inquiry_content}' => $inquiryContent,
        ]);

        return $emailMessage;
    }

    /**
     * Replaces placeholders in a template string with corresponding values.
     *
     * @param  string  $template  The template string containing placeholders.
     * @param  array  $placeholders  An associative array of placeholders and their replacements.
     * @return string The string with placeholders replaced by actual values.
     */
    private static function replacePlaceholders(string $template, array $placeholders): string
    {
        foreach ($placeholders as $placeholder => $replacement) {
            $template = str_replace($placeholder, $replacement, $template);
        }

        return $template;
    }

    /**
     * Generates the HTML content for inquiry details.
     *
     * @param  array  $mailData  Data related to the email, including inquiry details.
     * @return string The generated HTML string for inquiry content.
     */
    private static function generateInquiryContent($mailData, $customFormFields): string
    {
        $inquiryContent = '<div class="mt-2"><ul style="list-style-type: none; color:#111322 !important;">';
        foreach ($mailData as $key => $value) {
            if (!self::isExcludedField($key)) {
                $formattedValue = is_array($value) ? implode(', ', $value) : $value;
                $inquiryContent .= '<li class="mt-2"><strong class="text-base-100" style="color: #111322 !important;" >'.ucwords($customFormFields[$key]).':</strong> '.$formattedValue.'</li>';
            }
        }
        $inquiryContent .= '</ul></div>';

        return $inquiryContent;
    }

    public static function getEmailHeaderFooterSetting($agency){
        $globalEmailSequence = null;

        if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $agency->id)->with('galleries')->first()) {
            $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
            $globalEmailSequence = $globalEmailSequence->resolve();
        }
        $headerImage = $globalEmailSequence ? $globalEmailSequence['image'] : null;
        $footerNote  = $globalEmailSequence ? $globalEmailSequence['footer_note'] : $agency->title;

        return $email_header_footer_setting = [
            'header_image'     => $headerImage,
            'header_text'      => $agency->title,
            'footer_note'      => $footerNote,
            'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
        ];
    }

    /**
     * Determines whether a given field should be excluded from the inquiry content.
     *
     * @param  string  $field  The field name to check.
     * @return bool True if the field should be excluded, false otherwise.
     */
    private static function isExcludedField(string $field): bool
    {
        $excludedFields = ['_token', 'custom_form_id', 'g-recaptcha-response'];

        return in_array($field, $excludedFields, true);
    }

    public static function sendMail($mailSettings, $mailData, $agency, $customFormFields)
    {
        $sender_information = [
            'to_email'       => $mailData['email'],
            'from_email'     => 'notifications@ontripcart.com',
            'user_name'      => 'Tripcart',
            'reply_to'       => $mailSettings['reply_to'],
            'sender_address' => 'notifications@ontripcart.com',

        ];

        static::$email_header_footer_setting = [
            'header_image'     => null,
            'header_text'      => $agency->title,
            'footer_note'      => null,
            'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
        ];


        $basic_info = [
            'subject' => self::formatEmailSubject($mailSettings, $mailData['name']),
            'body'    => self::formatEmailMessage($mailSettings, $mailData, $customFormFields),
        ];


        $globalEmailSequence = null;

        if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $agency->id)->with('galleries')->first()) {
            $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
            $globalEmailSequence = $globalEmailSequence->resolve();
        }
        $headerImage = $globalEmailSequence ? $globalEmailSequence['image'] : null;
        $footerNote  = $globalEmailSequence ? $globalEmailSequence['footer_note'] : $agency->title;

        static::$email_header_footer_setting = [
            'header_image'     => $headerImage,
            'header_text'      => $agency->title,
            'footer_note'      => $footerNote,
            'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
        ];

        $user            = $agency->user;
        $userIntegration = EmailIntegration::select([
            'integration_type', 'sender_name', 'sender_email', 'agency_id'
        ])->where('agency_id', $agency->id)->first();
        if ($userIntegration) {
            if ($userIntegration && $userIntegration->integration_type == 'other') {
                $smtpConfig                           = $agency->smtp;
                $sender_information['sender_address'] = $userIntegration->sender_email??  $sender_information['from_email'];
                $sender_information['from_email'] = $userIntegration->sender_email??  $user?->email;
                $sender_information['user_name'] = $userIntegration->sender_name??  $sender_information['user_name'];
                $sender_information['reply_to'] = $userIntegration->sender_email??  $user?->email;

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
                // throw new \Exception("Other smtp integration not found");
                $mail_config = config('travel-sass.secondary_smtp_config');
                $sender_information['from_email'] = $userIntegration->sender_email??  $user?->email;
                $sender_information['user_name'] = $userIntegration->sender_name??  $sender_information['user_name'];
                $sender_information['reply_to'] = $userIntegration->sender_email??  $user?->email;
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
        try {
            if ($userIntegration && $userIntegration->integration_type == 'other') {
                $mailer = new Mailer(
                    'dynamic_smtp',
                    app('view'),
                    $smtpTransport,
                    app('events')
                );
                $mailer->to($sender_information['to_email'])
                    ->send(new MasterEmailFormat(static::$email_header_footer_setting, $sender_information, $basic_info));
            }else{
                throw new \Exception("Other smtp integration not found");
            }
        } catch (\Throwable $th) {
            \Log::info($th->getMessage());
        }
    }
}
