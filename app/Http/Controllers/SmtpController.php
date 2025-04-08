<?php

namespace App\Http\Controllers;

use App\Models\EmailIntegration;
use App\Response\ApiResponse;
use Illuminate\Http\Request;

class SmtpController extends Controller
{
    public function index()
    {
        $integration = auth()->user()->agency()->smtp()->select(['host', 'port', 'username', 'password', 'encryption'])->first();
        $integration = [
            'host' => $integration->host ?? null,
            'port' => $integration->port ?? null,
            'username' => $integration->username ?? null,
            'password' => $integration->password ?? null,
            'encryption' => $integration->encryption ?? null,
        ];
        return ApiResponse::success(['integration' => $integration], "Fetched Successfully");
    }

    public function checkSmtpConfig()
    {
        $agency = auth()->user()->agency;
        $integration = EmailIntegration::where('agency_id', $agency->id)->first();
        if ($integration->integration_type == 'other') {
            $smtp = auth()->user()->agency->smtp;
            if ($smtp) {
                return ApiResponse::success(['integration' => $smtp], "Fetched Successfully");
            }
        }
        return ApiResponse::error([],"SMTP configuration not found", 404);
    }
}
