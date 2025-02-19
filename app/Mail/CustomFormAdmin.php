<?php

namespace App\Mail;

use App\Services\Email\EmailContentFormattingService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomFormAdmin extends Mailable
{
    use Queueable, SerializesModels;

    private $mailSetting;
    private $mailData;
    private $agency;
    private $customFormFields;

    /**
     * Create a new message instance.
     */
    public function __construct($mailSetting, $mailData, $agency, $customFormFields)
    {
        $this->mailSetting      = $mailSetting;
        $this->mailData         = $mailData;
        $this->agency           = $agency;
        $this->customFormFields = $customFormFields;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $user = $this->agency->user;
        $name = $user->first_name.' '.$user->last_name;

        return new Envelope(
            from: new Address($this->mailSetting->from_address, $this->mailSetting->from_name),
            to: [new Address($this->mailSetting->admin_notification_to_address)],
            replyTo: [new Address($this->mailData['email'], $this->mailData['name'])],
            subject: EmailContentFormattingService::formatEmailSubject($this->mailSetting, $name, true),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.custom_form_admin',
            with: [
                'mailSetting'      => $this->mailSetting,
                'mailData'         => $this->mailData,
                'agency'           => $this->agency,
                'customFormFields' => $this->customFormFields,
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
