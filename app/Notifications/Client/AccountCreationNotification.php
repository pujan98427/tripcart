<?php

namespace App\Notifications\Client;

use App\Services\Email\AccountEmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountCreationNotification extends Notification
{
    use Queueable;
    public mixed $agency;
    public mixed $sender_information;
    /**
     * Create a new notification instance.
     */
    public function __construct($agency, $sender_information)
    {
        $this->agency = $agency;
        $this->sender_information = $sender_information;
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
        $emailTemplate = $emailService->getTemplate('new-account', $this->agency->id);
        // if ($emailTemplate) {
            $url = route('client.verify.email',$notifiable->slug);
            $formatedTemplate = $emailService->replaceEmailKeyWords($emailTemplate, $notifiable, $url);
            return (new MailMessage)
            ->from($this->sender_information['sender_address'], ($this->sender_information['sender_name']??'Tripcart'))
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
