<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestSequenceEmailFormat extends Mailable
{
    use Queueable, SerializesModels;

    public $email_header_footer_setting;
    public $sender_information;
    public $basic_info;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email_header_footer_setting, $sender_information, $basic_info)
    {
        $this->email_header_footer_setting = $email_header_footer_setting;
        $this->sender_information = $sender_information;
        $this->basic_info = $basic_info;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->sender_information['sender_address'], $this->sender_information['user_name']),
            replyTo: [
                new Address($this->sender_information['from_email'], $this->sender_information['user_name']),
            ],
            subject: $this->basic_info['subject'],
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            markdown: 'mail.test_sequence_email_format',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
