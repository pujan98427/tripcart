<?php

namespace App\Notifications\Webhook;

use App\Models\Webhook\Webhook;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WebhookDeactivatedNotification extends Notification
{
    use Queueable;
    protected $webhook;

    /**
     * Create a new notification instance.
     */
    public function __construct(Webhook $webhook)
    {
        $this->webhook = $webhook;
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
            ->subject('Webhook Deactivated')
            ->greeting('Hello ' . ($notifiable->first_name ?? 'Customer') . ',')
            ->line("The webhook for your account has been deactivated due to repeated failures.")
            ->line("Webhook URL: {$this->webhook->url}")
            ->line("If you wish to re-enable it, please update the endpoint or check the receiving service.")
            ->line('Thank you for your attention.');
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
