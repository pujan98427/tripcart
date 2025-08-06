<?php

namespace App\Observers;

use App\Enums\WebhookEvents;
use App\Http\Resources\API\Integrations\V1\LeadResource;
use App\Models\Lead;
use App\Services\Webhook\WebhookDispatcher;
use Throwable;
use Illuminate\Support\Facades\Log;

class FormSubmissionObserver
{
    public function created(Lead $lead): void
    {
        try {
            WebhookDispatcher::dispatch(
                $lead->agency_id,
                WebhookEvents::FORM_SUBMITTED->value,
                $lead,
                (new LeadResource($lead))->toArray(request())
            );
        } catch (Throwable $e) {
            Log::error('FormSubmissionObserver created error: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}
