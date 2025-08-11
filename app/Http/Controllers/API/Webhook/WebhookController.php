<?php

namespace App\Http\Controllers\API\Webhook;

use App\Http\Controllers\API\BaseApiController;
use App\Http\Requests\API\Webhook\WebhookRequest;
use App\Models\Webhook\Webhook;
use App\Http\Resources\API\Webhook\WebhookResource;
use Exception;
use Illuminate\Http\JsonResponse;

class WebhookController extends BaseApiController
{
    /**
     * Return allowed webhook event types and max keys.
     */
    public function accessTypeLists(): JsonResponse
    {
        try {
            $data = [
                'max_keys' => config('webhooks.max_keys', 25),
                'lists'    => config('webhooks.allowed_events', []),
            ];
            return $this->successResponse($data, 'Access type lists fetched successfully.');
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Failed to fetch access type lists.',
                $this->errorCode($e)
            );
        }
    }

    /**
     * List all webhooks for the current agency.
     */
    public function index(): JsonResponse
    {
        $webhooks = Webhook::withCount(['events'])
            ->where('agency_id', $this->userAgencyId())
            ->get();

        return $this->successResponse(
            WebhookResource::collection($webhooks),
            'Webhooks fetched successfully.'
        );
    }

    /**
     * Store a new webhook.
     */
    public function store(WebhookRequest $request): JsonResponse
    {
        try {
            $agency = userAgency();
            $agencyUsages = agencyUsages($agency->id);
                
            if (!data_get($agencyUsages, 'webhooks')) {
                return $this->errorResponse(
                    'Webhooks feature is not available in your current plan.',
                    $this->errorCode(new Exception('Plan restriction'))
                );
            }
            $webhook = Webhook::create([
                'agency_id'   => $this->userAgencyId(),
                'url'         => $request->get('url'),
                'access_type' => $request->get('access_type', []),
                'is_active'   => $request->get('is_active'),
            ]);
            return $this->successResponse(new WebhookResource($webhook), 'Webhook created successfully.');
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Failed to create webhook.',
                $this->errorCode($e)
            );
        }
    }

    /**
     * Show a single webhook by code.
     */
    public function show($code): JsonResponse
    {
        try {
            $webhook = Webhook::where('agency_id', $this->userAgencyId())
                ->where('id', decode($code))
                ->first();

            if (!$webhook) {
                return $this->errorResponse(
                    'Webhook not found.',
                    $this->errorCode(new \Exception('Webhook not found.'))
                );
            }

            return $this->successResponse(new WebhookResource($webhook), 'Webhook fetched successfully.');
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Failed to fetch webhook.',
                $this->errorCode($e)
            );
        }
    }

    /**
     * Update an existing webhook.
     */
    public function update(WebhookRequest $request, $code): JsonResponse
    {
        try {
            $data = [
                'url'         => $request->get('url'),
                'access_type' => $request->get('access_type', []),
                'is_active'   => $request->get('is_active'),
            ];
            if ($request->filled('is_active') && filter_var($request->get('is_active'), FILTER_VALIDATE_BOOLEAN)) {
                $data['error_count'] = 0;
                $data['is_message_visible'] = false;
            }
            $webhook = Webhook::updateOrCreate(
                [
                    'agency_id' => $this->userAgencyId(),
                    'id'        => decode($code),
                ],
                $data
            );
            return $this->successResponse(new WebhookResource($webhook), 'Webhook updated successfully.');
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Failed to update or create webhook.',
                $this->errorCode($e)
            );
        }
    }

    public function changeStatus($code): JsonResponse
    {
        try {
            $webhook = Webhook::where('agency_id', $this->userAgencyId())
                ->where('id', decode($code))
                ->first();

            if (!$webhook) {
                return $this->errorResponse(
                    'Webhook not found.',
                    $this->errorCode(new \Exception('Webhook not found.'))
                );
            }

            $isActive = request()->has('is_active')
                ? filter_var(request()->get('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : !$webhook->is_active;

            $data = ['is_active' => $isActive];

            if ($isActive === true) {
                $data['error_count'] = 0;
                $data['is_message_visible'] = false;
            }

            $webhook->update($data);

            return $this->successResponse(
                new WebhookResource($webhook),
                'Webhook status changed successfully.'
            );
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Failed to change webhook status.',
                $this->errorCode($e)
            );
        }
    }

    public function changeMessageVisible($code)
    {
        $webhook = Webhook::where('agency_id', $this->userAgencyId())
            ->where('id', decode($code))
            ->first();

        if (!$webhook) {
            return $this->errorResponse(
                'Webhook not found.',
                $this->errorCode(new \Exception('Webhook not found.'))
            );
        }

        $webhook->update(['is_message_visible' => request()->has('is_message_visible')
            ? filter_var(request()->get('is_message_visible'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            : !$webhook->is_message_visible]);

        return $this->successResponse(
            new WebhookResource($webhook),
            'Webhook message visible changed successfully.'
        );
    }

    /**
     * Delete a webhook.
     */
    public function destroy($code): JsonResponse
    {
        $webhook = Webhook::where('agency_id', $this->userAgencyId())
            ->where('id', decode($code))
            ->first();

        if (!$webhook) {
            $message = 'Webhook not found.';
            return $this->errorResponse(
                $message,
                $this->errorCode(new \Exception($message))
            );
        }

        $webhook->delete();

        return $this->successResponse(null, 'Webhook deleted successfully.');
    }
}
