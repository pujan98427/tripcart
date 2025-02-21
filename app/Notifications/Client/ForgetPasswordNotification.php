<?php

namespace App\Notifications\Client;

use App\Services\Email\AccountEmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ForgetPasswordNotification extends Notification
{
    use Queueable;
    public mixed $agency;
    /**
     * Create a new notification instance.
     */
    public function __construct($agency)
    {
        $this->agency = $agency;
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
        $emailService = new AccountEmailTemplateFormattingService();
        $emailTemplate = $emailService->getTemplate('forgot-password', $this->agency->id);
        if ($emailTemplate) {
            $url = route('client.set.forgot.password', $notifiable->remember_token);
            $formatedTemplate = $emailService->replaceEmailKeyWords($emailTemplate, $notifiable, $url);
            return (new MailMessage)
            ->subject($formatedTemplate['formattedSubject'])
            ->markdown('mail.client.forget-password', [
                'content' => $formatedTemplate['formattedBody'],
            ]);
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
}
