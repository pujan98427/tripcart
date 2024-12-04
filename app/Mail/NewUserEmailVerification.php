<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Support\Facades\URL;

class NewUserEmailVerification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function content()
    {
        $url = URL::temporarySignedRoute(
            'verify.new.email',
            now()->addMinutes(60),
            ['id' => $this->user->id]
        );
        $this->subject('Action Required: Please verify your new email');
        return new Content(
            markdown: 'mail.new_user_email_verification',
            with: [
                'name' => $this->user->first_name,
                'verificationUrl' => $url,
            ],
        );
    }
}

