<?php

namespace App\Observers;

use App\Enums\WebhookEvents;
use App\Models\Webhook\Webhook;
use Illuminate\Database\Eloquent\Model;

abstract class BaseObserver
{
    protected function webhooks(int $agencyId, string $event, Model $model)
    {
        $agencyUsages = agencyUsages($agencyId);
        if(isset($agencyUsages['webhooks']) && !$agencyUsages['webhooks']){
            return collect([]);
        }
        return Webhook::with([
            'agency',
            'events' => function ($query) use ($event, $model) {
                $query->where([
                    'status' => WebhookEvents::PENDING->value,
                    'event' => $event,
                    'eventable_id' => $model->id,
                    'eventable_type' => $model->getMorphClass(),
                ]);
            }
        ])
            ->where('agency_id', $agencyId)
            ->where('is_active', true)
            ->whereJsonContains('access_type', $event)
            ->get();
    }
}
