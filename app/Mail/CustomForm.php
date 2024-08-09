<?php

namespace App\Mail;

use App\Services\Email\EmailContentFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomForm extends Mailable
{
    use Queueable, SerializesModels;

    private $mailSetting;
    private $mailData;

    /**
     * Create a new message instance.
     */
    public function __construct($mailSetting, $mailData)
    {
        $this->mailSetting = $mailSetting;
        $this->mailData    = $mailData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
//        return new Envelope(
//            subject: EmailContentFormattingService::formatEmailSubject($this->mailSetting, $this->mailData),
//        );
//
        return new Envelope(
            new Address($this->mailSetting['from_address'], $this->mailSetting['from_name']),
            replyTo: [
                new Address($this->mailSetting['reply_to'], $this->mailSetting['from_name']),
            ],
            subject: EmailContentFormattingService::formatEmailSubject($this->mailSetting, $this->mailData['name']),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.custom_form',
            with: [
                'mailSetting' => $this->mailSetting,
                'message'    => EmailContentFormattingService::formatEmailMessage($this->mailSetting, $this->mailData),
            ]
        );
    }


    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
