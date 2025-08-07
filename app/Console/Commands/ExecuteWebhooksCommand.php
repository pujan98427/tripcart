<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Webhook\WebhookEvent;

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
        $startMsg = str_repeat('#', 30) . ' Starting Webhooks Execution ' . str_repeat('#', 30);
        $endMsg = str_repeat('#', 30) . ' Webhooks Execution Completed ' . str_repeat('#', 30);

        $this->info($startMsg);
        Log::info($startMsg);

        if ($agencyId) {
            $this->executeWebhooksForAgency($agencyId);
        } else {
            $this->executeWebhooksForAllAgencies();
        }

        $this->info($endMsg);
        Log::info($endMsg);

        return self::SUCCESS;
    }

    /**
     * Get the common query for fetching webhook events.
     *
     * @param int|null $agencyId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function webhookEventsQuery($agencyId = null)
    {
        $query = WebhookEvent::query()
            ->where('status', '!=', 'sent')
            ->whereHas('webhook', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('created_at', 'asc')
            ->limit(5);

        if ($agencyId) {
            $query->where('agency_id', $agencyId);
        }

        return $query;
    }

    /**
     * Execute webhooks for a specific agency.
     *
     * @param int $agencyId
     * @return void
     */
    private function executeWebhooksForAgency($agencyId): void
    {
        $webhookEvents = $this->webhookEventsQuery($agencyId)->get();

        if ($webhookEvents->isEmpty()) {
            $msg = "No webhook events found for agency ID: {$agencyId}";
            $this->info($msg);
            Log::info($msg);
            return;
        }

        foreach ($webhookEvents as $webhookEvent) {
            if ($webhookEvent instanceof WebhookEvent) {
                $this->executeWebhookEvent($webhookEvent);
            } else {
                Log::warning("Expected instance of WebhookEvent, got " . (is_object($webhookEvent) ? get_class($webhookEvent) : gettype($webhookEvent)));
            }
        }

        $msg = "Webhooks execution for agency ID: {$agencyId} completed.";
        $this->info($msg);
        Log::info($msg);
    }

    /**
     * Execute webhooks for all agencies.
     *
     * @return void
     */
    private function executeWebhooksForAllAgencies(): void
    {
        $webhookEvents = $this->webhookEventsQuery()->get();

        if ($webhookEvents->isEmpty()) {
            $msg = "No webhook events found for any agency.";
            $this->info($msg);
            Log::info($msg);
            return;
        }

        $eventsByAgency = $webhookEvents->groupBy('agency_id');

        foreach ($eventsByAgency as $agencyId => $events) {
            foreach ($events as $webhookEvent) {
                $this->executeWebhookEvent($webhookEvent);
            }
            $msg = "Webhooks execution for agency ID: {$agencyId} completed.";
            $this->info($msg);
            Log::info($msg);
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
            Log::warning("Webhook event ID: {$webhookEvent->id} skipped. Webhook is missing or inactive.");
            return;
        }

        try {
            $webhook->refresh();
            if ($webhook->error_count >= config('webhooks.max_retries')) {
                Log::info("Webhook ID {$webhook->id} has been disabled after reaching max retries.");
                return;
            }

            $response = Http::withOptions([
                    'timeout' => 10,
                ])
                ->acceptJson()
                ->asJson()
                ->post($webhook->url, $webhookEvent->payload);

            Log::info("Webhook event ID: {$webhookEvent->id} sent.", [
                'response' => $response->body(),
            ]);

            if ($response->successful()) {
                $webhookEvent->status = 'sent';
                $webhook->error_count = 0;
                $webhookEvent->logs()->create([
                    'response' => $response->body(),
                    'status_code' => $response->status()
                ]);
            } else {
                $webhookEvent->status = 'failed';
                $webhook->error_count = ($webhook->error_count ?? 0) + 1;
                $responseBody = $response->body();
                $errorMessage = 'Unknown error';

                if (!empty($responseBody)) {
                    $decoded = json_decode($responseBody, true);
                    if (is_array($decoded) && isset($decoded['message'])) {
                        $errorMessage = $decoded['message'];
                    } else {
                        $errorMessage = $responseBody;
                    }
                }

                $webhookEvent->logs()->create([
                    'error_message' => $errorMessage,
                    'status_code' => $response->status()
                ]);
            }
            $webhook->save();
        } catch (\Throwable $e) {
            Log::error("Exception while sending webhook event ID: {$webhookEvent->id}", [
                'error' => $e->getMessage(),
            ]);
            $webhookEvent->status = 'failed';
            $webhook->error_count = ($webhook->error_count ?? 0) + 1;
            $webhook->save();
            $webhookEvent->logs()->create([
                'error_message' => $e->getMessage(),
                'status_code' => $e->getCode()
            ]);
        } finally {
            $webhook->refresh();
            if ($webhook->error_count >= config('webhooks.max_retries')) {
                $webhook->is_active = false;
                $webhook->save();
            }
            Log::info("Webhook error count after execution: {$webhook->error_count}");
            Log::info("Webhook is active: {$webhook->is_active}");
            $webhookEvent->save();
            Log::info("Webhook event ID: {$webhookEvent->id} completed.");
        }
    }
}
