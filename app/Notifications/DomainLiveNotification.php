<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DomainLiveNotification extends Notification
{
    use Queueable;

    public $domain;
    /**
     * Create a new notification instance.
     */
    public function __construct($domain)
    {
        $this->domain = $domain;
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
                    ->subject('Domain is Live')
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url($this->domain))
                    ->line('Thank you for using our application!');
    }
}
