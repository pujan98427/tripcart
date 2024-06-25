<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use App\Services\Email\BrevoListService;
use Illuminate\Http\Request;

class BrevoController extends Controller
{
    public function index()
    {
        $integration = auth()->user()->brevo()->select(['api_key', 'list_id'])->where('agency_id', auth()->user()->agency_id)->first();
        $integration = [
            'api_key'=>$integration->api_key??null,
            'list_id'=>$integration->list_id??null,
        ];
        return ApiResponse::success(['integration' => $integration], "Fetched Successfully");
    }

    public function brevoListIds(Request $request)
    {
        if ($request->api_key) {
            $list_ids = BrevoListService::getList($request->api_key);
            return $list_ids;
        }
        return [];
    }
}
