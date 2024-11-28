<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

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
                    ->subject('Hurray!! Your website is now LIVE')
                    ->greeting("Dear $notifiable->first_name,")
                    ->line('Great news—your custom domain is now online! We’re thrilled to see your business take its first steps toward success.')
                    ->line('Start exploring your live website today and share it with your customers to begin receiving bookings.')
                    ->action('Click to view your website', url($this->domain))
                    ->line('Don’t forget, you can refine your site, update tours, and add new features whenever you like.')
                    ->line('If you have any questions or need help, feel free to contact our support team at support@tripcart.com ')
                    ->salutation(new HtmlString('Wishing you great success,<br>Tripcart Team'));
    }
}
