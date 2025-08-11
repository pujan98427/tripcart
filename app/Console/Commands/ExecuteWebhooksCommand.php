<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Webhook\WebhookEvent;
use App\Notifications\Webhook\WebhookDeactivatedNotification;

class ExecuteWebhooksCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:execute-webhooks {agency_id? : The ID of the agency (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Execute webhooks, optionally for a specific agency';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');
        if ($agencyId) {
            $webhookEvents = $this->webhookEventsQuery($agencyId)->get();
        } else {
            $webhookEvents = $this->webhookEventsQuery()->get();
        }
        $this->processWebhookEvents($webhookEvents);

        return self::SUCCESS;
    }

    /**
     * Build the query for fetching webhook events.
     *
     * @param int|null $agencyId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function webhookEventsQuery($agencyId = null)
    {
        $query = WebhookEvent::query()
            ->where('status', '!=', 'sent')
            ->whereHas('webhook', function ($q) {
                $q->where('is_active', true);
            })
            ->with('webhook.agency.user')
            ->orderBy('created_at', 'asc')
            ->limit(5);

        if ($agencyId) {
            $query->where('agency_id', $agencyId);
        }

        return $query;
    }

    /**
     * Process a collection of webhook events.
     *
     * @param \Illuminate\Support\Collection $webhookEvents
     * @return void
     */
    private function processWebhookEvents($webhookEvents): void
    {
        if ($webhookEvents->isEmpty()) {
            return;
        }

        foreach ($webhookEvents as $webhookEvent) {
            if ($webhookEvent instanceof WebhookEvent) {
                $this->executeWebhookEvent($webhookEvent);
            } else {
                $this->logUnexpectedWebhookEvent($webhookEvent);
            }
        }
    }

    /**
     * Execute a single webhook event.
     *
     * @param \App\Models\Webhook\WebhookEvent $webhookEvent
     * @return void
     */
    private function executeWebhookEvent(WebhookEvent $webhookEvent): void
    {
        $webhook = $webhookEvent->webhook;

        if (!$webhook || !$webhook->is_active) {
            return;
        }

        try {
            $webhook->refresh();

            if ($webhook->error_count >= config('webhooks.max_retries')) {
                return;
            }

            $response = $this->sendWebhookRequest($webhook->url, $webhookEvent->payload);

            if ($response->successful()) {
                $this->handleSuccessfulWebhook($webhookEvent, $webhook, $response);
            } else {
                $this->handleFailedWebhook($webhookEvent, $webhook, $response);
            }

            $webhook->save();
        } catch (\Throwable $e) {
            $this->handleWebhookException($webhookEvent, $webhook, $e);
        } finally {
            $webhook->refresh();
            if ($webhook->error_count >= config('webhooks.max_retries')) {
                $webhook->is_active = false;
                $webhook->is_message_visible = true;
                $webhook->save();
                if ($webhook->agency->user && $webhook->agency->user->email) {
                    $webhook->agency->user->notify(new WebhookDeactivatedNotification($webhook));
                }
            }
            $webhookEvent->save();
        }
    }

    /**
     * Send the webhook HTTP request.
     *
     * @param string $url
     * @param array $payload
     * @return \Illuminate\Http\Client\Response
     */
    private function sendWebhookRequest($url, $payload)
    {
        return Http::withOptions([
                'timeout' => 10,
            ])
            ->acceptJson()
            ->asJson()
            ->post($url, $payload);
    }

    /**
     * Handle a successful webhook response.
     *
     * @param \App\Models\Webhook\WebhookEvent $webhookEvent
     * @param $webhook
     * @param \Illuminate\Http\Client\Response $response
     * @return void
     */
    private function handleSuccessfulWebhook(WebhookEvent $webhookEvent, $webhook, $response): void
    {
        $webhookEvent->status = 'sent';
        $webhook->error_count = 0;
        $webhookEvent->logs()->create([
            'response' => $response->body(),
            'status_code' => $response->status(),
        ]);
    }

    /**
     * Handle a failed webhook response.
     *
     * @param \App\Models\Webhook\WebhookEvent $webhookEvent
     * @param $webhook
     * @param \Illuminate\Http\Client\Response $response
     * @return void
     */
    private function handleFailedWebhook(WebhookEvent $webhookEvent, $webhook, $response): void
    {
        $webhookEvent->status = 'failed';
        $webhook->error_count = ($webhook->error_count ?? 0) + 1;

        $errorMessage = $this->extractErrorMessage($response->body());

        $webhookEvent->logs()->create([
            'error_message' => $errorMessage,
            'status_code' => $response->status(),
        ]);
    }

    /**
     * Extract error message from response body.
     *
     * @param string $responseBody
     * @return string
     */
    private function extractErrorMessage($responseBody): string
    {
        $errorMessage = 'Unknown error';

        if (!empty($responseBody)) {
            $decoded = json_decode($responseBody, true);
            if (is_array($decoded) && isset($decoded['message'])) {
                $errorMessage = $decoded['message'];
            } else {
                $errorMessage = $responseBody;
            }
        }

        return $errorMessage;
    }

    /**
     * Handle exception during webhook execution.
     *
     * @param \App\Models\Webhook\WebhookEvent $webhookEvent
     * @param $webhook
     * @param \Throwable $e
     * @return void
     */
    private function handleWebhookException(WebhookEvent $webhookEvent, $webhook, \Throwable $e): void
    {
        Log::error("Exception while sending webhook event ID: {$webhookEvent->id}", [
            'error' => $e->getMessage(),
        ]);
        $webhookEvent->status = 'failed';
        $webhook->error_count = ($webhook->error_count ?? 0) + 1;
        $webhook->save();
        $webhookEvent->logs()->create([
            'error_message' => $e->getMessage(),
            'status_code' => $e->getCode(),
        ]);
    }

    /**
     * Log unexpected webhook event type.
     *
     * @param mixed $webhookEvent
     * @return void
     */
    private function logUnexpectedWebhookEvent($webhookEvent): void
    {
        Log::warning(sprintf(
            'Expected instance of WebhookEvent, got %s',
            is_object($webhookEvent) ? get_class($webhookEvent) : gettype($webhookEvent)
        ));
    }
}
