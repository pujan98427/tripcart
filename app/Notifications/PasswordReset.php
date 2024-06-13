<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordReset extends Notification
{
    use Queueable;

    public mixed $token;
    public mixed $agency;
    public mixed $authUser;

    /**
     * Create a new notification instance.
     */
    public function __construct($authUser, $agency, $token)
    {
        $this->token = $token;
        $this->agency = $agency;
        $this->authUser = $authUser;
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
            ->subject(`You’re invited to join ${this->agency->title}`)
            ->line('Hello') // Here are the lines you can safely override
            ->line(`${this->authUser->first_name} ${this->authUser->last_name} has invited you to join ${this->agency->title}`) // Here are the lines you can safely override
            ->action('Click here to join', url('password/reset', $this->token))
            ->line('Best regards,')
            ->line('TripCart Team')
            ->line('This is an automated email from TripCart. Please do not reply to this email.');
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
