<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\Agency;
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
    }

    /**
     * Execute webhooks for a specific agency.
     *
     * @param int $agencyId
     * @return void
     */
    private function executeWebhooksForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);

        if (!$agency) {
            $errorMsg = "Agency with ID {$agencyId} not found for webhooks execution.";
            $this->error($errorMsg);
            Log::error($errorMsg);
            return;
        }

        $webhookEvents = WebhookEvent::where('agency_id', $agencyId)->get();

        if ($webhookEvents->isEmpty()) {
            $this->info("No webhook events found for agency ID: {$agencyId}");
            return;
        }

        foreach ($webhookEvents as $webhookEvent) {
            $this->executeWebhookEvent($webhookEvent);
        }

        $this->info("Webhooks execution for agency ID: {$agencyId} completed.");
    }

    /**
     * Execute webhooks for all agencies.
     *
     * @return void
     */
    private function executeWebhooksForAllAgencies()
    {
        $webhookEvents = WebhookEvent::all();

        if ($webhookEvents->isEmpty()) {
            $this->info("No webhook events found for any agency.");
            return;
        }

        // Group events by agency to avoid repeated agency lookups
        $eventsByAgency = $webhookEvents->groupBy('agency_id');

        foreach ($eventsByAgency as $agencyId => $events) {
            $this->executeWebhooksForAgency($agencyId);
        }
    }

    /**
     * Execute a single webhook event.
     *
     * @param \App\Models\Webhook\WebhookEvent $webhookEvent
     * @return void
     */
    private function executeWebhookEvent(WebhookEvent $webhookEvent)
    {
        Log::info("Executing webhook event ID: ", ['event' => $webhookEvent]);
    }
}
