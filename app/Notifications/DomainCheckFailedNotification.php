<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class DomainCheckFailedNotification extends Notification
{
    use Queueable;

    public $domain;
    /**
     * Create a new notification instance.
     */
    public function __construct($domain)
    {
        $this->domain;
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
                    ->subject('Oh no! Your site faced issues going LIVE')
                    ->greeting("Dear $notifiable->first_name,")
                    ->line('Unfortunately, your custom domain isn’t live yet. This means your website isn’t online or accessible to customers.')
                    ->line('Please check your Tripcart dashboard and try to get your site live again. Here are a few things you can check to get your domain online:')
                    ->line(new HtmlString('<ul>
                    <li><b>Domain Name</b>: Make sure you typed your domain name correctly, sometimes a small typo can be the reason.</li>
                    <li><b>DNS Settings</b>: Ensure your domain is correctly pointed to Tripcart’s servers.</li>
                    <li><b>Domain Verification</b>: Confirm that your domain is verified and active.</li>
                    </ul>'))
                    ->line('If you’re unsure or are still having issues, our support team is here to help at support@tripcart.com.')
                    ->line('Wishing you great success')
                    ->salutation(new HtmlString('We’re here to help make sure your website goes live smoothly!<br>Tripcart Team'));
    }
}
