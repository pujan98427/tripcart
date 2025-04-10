<?php

namespace App\Notifications\Client;

use App\Services\Email\AccountEmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;

class AccountCreationNotification extends Notification
{
    use Queueable;
    public mixed $agency;
    public mixed $userIntegration;
    /**
     * Create a new notification instance.
     */
    public function __construct($agency, $userIntegration = null)
    {
        $this->agency = $agency;
        $this->userIntegration = $userIntegration;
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
        if ($this->userIntegration) {
            if ($this->userIntegration->integration_type == 'other') {
                $smtpConfig                           = $this->agency->smtp;
                $sender_information['sender_address'] = $this->userIntegration->sender_email;
                Config::set('mail.mailers.smtp', [
                    'transport'  => 'smtp',
                    'host'       => $smtpConfig->host,
                    'port'       => $smtpConfig->port,
                    'encryption' => $smtpConfig->encryption,
                    'username'   => $smtpConfig->username,
                    'password'   => $smtpConfig->password,
                ]);
            } else {
                $mail_config = config('travel-sass.secondary_smtp_config');
                $sender_information['sender_address'] = $mail_config['from_address'];
                Config::set('mail.mailers.smtp', [
                    'transport'  => $mail_config['transport'],
                    'host'       => $mail_config['host'],
                    'port'       => $mail_config['port'],
                    'encryption' => $mail_config['encryption'],
                    'username'   => $mail_config['username'],
                    'password'   => $mail_config['password'],
                ]);
                Config::set('mail.from', [
                    'address' => $sender_information['sender_address'],
                ]);
            }
        }

        $emailService = new AccountEmailTemplateFormattingService();
        $emailTemplate = $emailService->getTemplate('new-account', $this->agency->id);
        // if ($emailTemplate) {
            $url = route('client.verify.email',$notifiable->slug);
            $formatedTemplate = $emailService->replaceEmailKeyWords($emailTemplate, $notifiable, $url);
            return (new MailMessage)
            ->from($sender_information['sender_address'])
            ->subject($formatedTemplate['formattedSubject'])
            ->markdown('mail.client.account-creation', [
                'content' => $formatedTemplate['formattedBody'],
            ]);
        // }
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
}
