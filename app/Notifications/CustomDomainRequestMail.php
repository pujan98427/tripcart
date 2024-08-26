<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomDomainRequestMail extends Notification
{
    use Queueable;
    public $site;
    /**
     * Create a new notification instance.
     */
    public function __construct($site)
    {
        $this->site = $site;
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
        return (new MailMessage)
                    ->subject('New request to migrate to custom domain received')
                    ->line("Site URL: $this->site")
                    ->line('Thank you for using our application!');
    }
}
