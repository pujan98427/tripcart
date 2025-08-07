<?php

namespace App\Jobs\Webhook;

use App\Mail\Webhook\WebhookDeactivatedMail;
use App\Models\Webhook\Webhook;
use App\Models\Webhook\WebhookLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;


class WebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Webhook $webhook;
    protected string $event;
    protected array $payload;

    public function __construct(Webhook $webhook, string $event, array $payload)
    {
        $this->webhook = $webhook;
        $this->event = $event;
        $this->payload = $payload;
    }

    public function handle()
    {
        if (!$this->webhook->is_active) return;

        $signature = hash_hmac('sha256', json_encode($this->payload), config('webhooks.signature_secret'));
        $headers = [
            'Content-Type' => 'application/json',
            'X-Signature' => $signature,
        ];

        try {
            $response = Http::withHeaders($headers)->post($this->webhook->url, $this->payload);

            WebhookLog::create([
                'webhook_id' => $this->webhook->id,
                'event' => $this->event,
                'payload' => $this->payload,
                'response' => $response->body(),
                'status' => $response->status(),
            ]);

            if ($response->failed()) {
                $this->handleFailure("HTTP Error: {$response->status()}");
            } else {
                $this->webhook->update(['error_count' => 0]);
            }
        } catch (\Throwable $e) {
            $this->handleFailure($e->getMessage());
        }
    }

    protected function handleFailure(string $errorMessage)
    {
        $this->webhook->increment('error_count');
        WebhookLog::create([
            'webhook_id' => $this->webhook->id,
            'event' => $this->event,
            'payload' => $this->payload,
            'error_message' => $errorMessage,
            'status' => 500,
        ]);

        if ($this->webhook->error_count >= config('webhooks.max_retries')) {
            $this->webhook->update(['is_active' => false]);

            Mail::to(config('webhooks.error_email'))
                ->send(new WebhookDeactivatedMail($this->webhook, $errorMessage));

            $customerEmail = $this->payload[config('webhooks.notification_email_field')] ?? null;
            if ($customerEmail) {
                Mail::to($customerEmail)
                    ->send(new WebhookDeactivatedMail($this->webhook, $errorMessage));
            }
        }
    }
}
