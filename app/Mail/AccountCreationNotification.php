<?php

namespace App\Mail;

use App\Services\Email\AccountEmailTemplateFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountCreationNotification extends Mailable
{
    use Queueable, SerializesModels;
    public mixed $agency;
    public mixed $sender_information;
    public mixed $formatedTemplate;
    public mixed $email_header_footer_setting;
    /**
     * Create a new message instance.
     */
    public function __construct($agency, $sender_information, $formatedTemplate, $email_header_footer_setting)
    {
        $this->agency = $agency;
        $this->sender_information = $sender_information;
        $this->formatedTemplate = $formatedTemplate;
        $this->email_header_footer_setting = $email_header_footer_setting;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(($this->sender_information['sender_address'] ?? $this->sender_information['from_email']), $this->sender_information['user_name']),
            to: [new Address($this->sender_information['to_email'])],
            replyTo: [
                new Address($this->sender_information['from_email'], $this->sender_information['user_name']),
            ],
            subject: $this->formatedTemplate['formattedSubject'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.client.account-creation-new',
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
