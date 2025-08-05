<?php

namespace App\Http\Controllers\API\Webhook;

use App\Http\Controllers\API\BaseApiController;
use App\Models\Webhook\Webhook;
use App\Http\Resources\API\Webhook\WebhookResource;

class WebhookController extends BaseApiController
{
    public function index()
    {
        $webhooks = Webhook::all();
        return $this->successResponse(
            WebhookResource::collection($webhooks),
            'Webhooks fetched successfully.'
        );
    }
}
