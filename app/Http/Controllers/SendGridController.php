<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use Illuminate\Http\Request;

class SendGridController extends Controller
{
    public function index()
    {
        $integration = auth()->user()->sendgrid()->select(['api_key'])->first();
        $integration = [
            'api_key' => $integration->api_key ?? null,
        ];
        return ApiResponse::success(['integration' => $integration], "Fetched Successfully");
    }
}
