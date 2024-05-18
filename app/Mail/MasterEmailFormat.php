<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MasterEmailFormat extends Mailable
{
    use Queueable, SerializesModels;

    public $sender_information;
    public $basic_info;

    public function __construct($sender_information, $basic_info)
    {
        $this->sender_information = $sender_information;
        $this->basic_info = $basic_info;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            new Address('notifications@excurlo.com', $this->sender_information['user_name']),
            replyTo: [
                new Address($this->sender_information['from_email'], $this->sender_information['user_name']),
            ],
            subject: $this->basic_info['subject'],
        );
    }

    public function content()
    {
        return new Content(
            markdown: 'mail.master_email_format',
        );
    }

    public function attachments()
    {
        return [];
    }
}
