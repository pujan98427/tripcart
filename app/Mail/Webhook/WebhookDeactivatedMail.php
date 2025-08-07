<?php

namespace App\Mail\Webhook;

use App\Models\Webhook\Webhook;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WebhookDeactivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Webhook $webhook;
    public string $reason;
    /**
     * Create a new message instance.
     */
    public function __construct(Webhook $webhook, string $reason)
    {
        $this->webhook = $webhook;
        $this->reason = $reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Webhook Deactivated Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.webhook.deactivated',
            with: [
                'webhook' => $this->webhook,
                'reason' => $this->reason,
            ],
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
