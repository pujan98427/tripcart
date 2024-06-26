<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionRenewFailedNotification extends Notification
{
    use Queueable;

    public mixed $operation;
    public mixed $planName;
    public mixed $billAmount;

    /**
     * Create a new notification instance.
     */
    public function __construct($operation, $planName, $billAmount)
    {
        $this->operation = $operation;
        $this->planName = $planName;
        $this->billAmount = $billAmount;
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
            ->subject("Your ".config('app.name', 'TripCart')." Subscription $this->operation failed!")
            ->markdown("mail.subscription-renew-failed-email", [
                'notifiable' =>$notifiable,
                'operation' => $this->operation,
                'planName' => $this->planName,
                'billAmount' => $this->billAmount,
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
