<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;


class TestConfigMail extends Mailable
{
    use Queueable, SerializesModels;
    public $agency;
    public $from_address;
    public $from_name;
    public $to_email;
    /**
     * Create a new message instance.
     */
    public function __construct($agency, $from_address, $from_name, $to_email)
    {
        $this->agency = $agency;
        $this->from_address = $from_address;
        $this->from_name = $from_name;
        $this->to_email = $to_email;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->from_address, $this->from_name),
            to: [new Address($this->to_email)],
            subject: 'Email Configuration Test Successful - Tripcart',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.test-email',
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
