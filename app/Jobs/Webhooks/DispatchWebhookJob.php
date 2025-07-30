<?php

namespace App\Jobs\Webhooks;

use App\Models\Webhooks\Webhook;
use App\Models\Webhooks\WebhookLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;


class DispatchWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Webhook $webhook;
    public array $payload;
    public string $event;

    public function __construct(Webhook $webhook, array $payload, string $event)
    {
        $this->webhook = $webhook;
        $this->payload = $payload;
        $this->event = $event;
    }

    public function handle(): void
    {
        try {
            $response = Http::withHeaders([
                'X-Webhook-Event' => $this->event,
                'X-API-Key' => $this->webhook->accessCredential->api_key,
            ])
            ->timeout(10)
            ->post($this->webhook->url, $this->payload);

            $status = $response->status();

            // Log webhook response
            WebhookLog::create([
                'event_id' => $this->payload['event_id'],
                'webhook_id' => $this->webhook->id,
                'event' => $this->event,
                'payload' => $this->payload,
                'http_status' => $status,
                'response' => $response->body(),
            ]);

            // Reset retry count on success
            if ($status >= 200 && $status < 300) {
                $this->webhook->update(['retry_count' => 0]);
            } else {
                $this->handleFailure();
            }

        } catch (\Exception $e) {
            $this->handleFailure($e->getMessage());
        }
    }

    private function handleFailure($error = null): void
    {
        $this->webhook->increment('retry_count');

        if ($this->webhook->retry_count >= 10) {
            $this->webhook->update(['is_active' => false]);

            // Optional: Send alert email to admin or agency
            Mail::raw(
                "Webhook disabled after 10 failed attempts:\n\n{$this->webhook->name}\n{$this->webhook->url}",
                function ($message) {
                    $message->to(config('webhook.error_email', 'alokcdhy@gmail.com'))
                            ->subject('Webhook Disabled');
                }
            );
        }
    }
}
