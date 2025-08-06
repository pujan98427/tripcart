<?php

namespace App\Observers;

use App\Enums\WebhookEvents;
use App\Http\Resources\API\Integrations\V1\LeadResource;
use App\Models\Lead;
use App\Services\Webhook\WebhookDispatcher;
use Illuminate\Support\Facades\Log;
use Throwable;

class FormSubmissionObserver
{
    /**
     * Handle the Lead "created" event.
     *
     * @param  \App\Models\Lead  $lead
     * @return void
     */
    public function created(Lead $lead): void
    {
        try {
            $event = WebhookEvents::FORM_SUBMITTED->value;
            $payload = $this->buildPayload($event, $lead);

            WebhookDispatcher::dispatch(
                $lead->agency_id,
                $event,
                $lead,
                $payload
            );
        } catch (Throwable $e) {
            Log::error(
                'FormSubmissionObserver: Error dispatching webhook on lead creation.',
                [
                    'lead_id' => $lead->id ?? null,
                    'agency_id' => $lead->agency_id ?? null,
                    'exception' => $e
                ]
            );
        }
    }

    /**
     * Build the webhook payload for the given event and lead.
     *
     * @param  string  $event
     * @param  \App\Models\Lead  $lead
     * @return array
     */
    protected function buildPayload(string $event, Lead $lead): array
    {
        $payload = (new LeadResource($lead))->toArray(request());
        $payload['event'] = $event;
        return $payload;
    }
}
