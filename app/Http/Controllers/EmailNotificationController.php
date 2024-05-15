<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Response\ApiResponse;
use App\Models\EmailSequenceEmail;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Email\EmailSequenceResource;

class EmailNotificationController extends Controller
{
    public function index(Request $request)
    {
        $admin_email_notifications = EmailSequenceEmail::where('user_id', auth()->id())->whereType('admin')->get();
        $customer_email_notifications = EmailSequenceEmail::where('user_id', auth()->id())->whereType('customer')->get();

        if(!$admin_email_notifications && !$customer_email_notifications){
            return ApiResponse::error([],"Notifications not found");
        }
        return ApiResponse::successObject([
                                            'admin_email_notifications'=>EmailSequenceResource::collection($admin_email_notifications),
                                            'customer_email_notifications'=>EmailSequenceResource::collection($customer_email_notifications),
                                        ], 'Loaded successfully', Response::HTTP_OK);
    }
}
