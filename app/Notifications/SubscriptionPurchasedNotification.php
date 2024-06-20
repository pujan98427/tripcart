<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionPurchasedNotification extends Notification
{
    use Queueable;

    public mixed $planName;
    public mixed $supportEmail;

    /**
     * Create a new notification instance.
     */
    public function __construct($planName, $supportEmail)
    {
        $this->planName = $planName;
        $this->supportEmail = $supportEmail;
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
            ->subject("Welcome to ".config('app.name', 'TripCart')." Premium – Your Subscription is Active!")
                    ->markdown("mail.subscription-purchased-email", [
                        'notifiable' =>$notifiable,
                        'planName' => $this->planName,
                        'supportEmail' => $this->supportEmail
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
