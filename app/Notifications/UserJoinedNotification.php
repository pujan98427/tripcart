<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserJoinedNotification extends Notification
{
    use Queueable;

    public mixed $admin;
    public mixed $user;
    public mixed $roles;

    /**
     * Create a new message instance.
     */
    public function __construct($admin, $user, $roles)
    {
        $this->admin = $admin;
        $this->user = $user;
        $this->roles = $roles;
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
            ->markdown('mail.user-joined-email', [
                'admin' => $this->admin,
                'user' => $this->user,
                'roles' => $this->roles,
            ])
            ->subject("{$this->user->first_name } {$this->user->last_name} successfully joined your workspace!");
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
