<?php

namespace App\Http\Controllers\API\Webhook;

use App\Http\Controllers\API\BaseApiController;
use App\Models\Webhook\Webhook;
use App\Http\Resources\API\Webhook\WebhookResource;

class WebhookController extends BaseApiController
{

    public function accessTypeLists()
    {
        try {
            return $this->successResponse([
                'max_keys' => config('webhooks.max_keys', 25),
                'allowed_events' => config('webhooks.allowed_events', []),
            ], 'Access type lists fetched successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Failed to fetch access type lists.',
                $this->errorCode($e)
            );
        }
    }

    public function index()
    {
        $webhooks = Webhook::withCount(['events', 'logs'])->where('agency_id', $this->userAgencyId())->get();
        return $this->successResponse(
            WebhookResource::collection($webhooks),
            'Webhooks fetched successfully.'
        );
    }
}
