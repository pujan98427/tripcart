<?php

namespace App\Notifications\Client;

use App\Traits\AgencyHomePage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountCreationNotification extends Notification
{
    use Queueable, AgencyHomePage;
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
        $url = $this->useAgencyHomePage() . "/client/email/$notifiable->slug/verify";
        $subject = "Verify Your " . $this->agency->title . " Account";
        return (new MailMessage)
            ->subject($subject)
            ->markdown('mail.client.account-creation', [
                'notifiable' => $notifiable,
                'agency' => $this->agency,
                'url' => $url
            ]);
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
