<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use Illuminate\Http\Request;

class BrevoController extends Controller
{
    public function index()
    {
        $integration = auth()->user()->brevo()->select(['api_key', 'list_id'])->first();
        
        return ApiResponse::success(['integration' => $integration], "Fetched Successfully");
    }
}
