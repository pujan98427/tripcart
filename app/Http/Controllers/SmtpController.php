<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use Illuminate\Http\Request;

class SmtpController extends Controller
{
    public function index()
    {
        $integration = auth()->user()->smtp()->select(['host', 'port', 'username', 'password'])->first();
        $integration = [
            'host' => $integration->host ?? null,
            'port' => $integration->port ?? null,
            'username' => $integration->username ?? null,
            'password' => $integration->password ?? null,
        ];
        return ApiResponse::success(['integration' => $integration], "Fetched Successfully");
    }
}
