<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionRenewFailedNotification extends Notification
{
    use Queueable;

    public mixed $planName;
    public mixed $dueAmount;
    public mixed $supportEmail;

    /**
     * Create a new notification instance.
     */
    public function __construct($planName, $dueAmount, $supportEmail)
    {
        $this->planName = $planName;
        $this->dueAmount = $dueAmount;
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
            ->subject("Your ".config('app.name', 'TripCart')." Subscription Renewal failed!")
            ->markdown("mail.subscription-renew-failed-email", [
                'notifiable' =>$notifiable,
                'planName' => $this->planName,
                'dueAmount' => $this->dueAmount,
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
