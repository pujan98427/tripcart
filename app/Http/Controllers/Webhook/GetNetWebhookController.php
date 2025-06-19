<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class GetNetWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            Log::info('Received GetNet webhook', [
                'headers' => $request->headers->all(),
                'body' => $request->getContent(),
                'payload' => $request->all(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            return response()->json(['message' => 'Webhook received'], 200);
        } catch (Exception $e) {
            Log::error('Error handling GetNet webhook: ' . $e->getMessage(), [
                'exception' => $e,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }
    }
}
