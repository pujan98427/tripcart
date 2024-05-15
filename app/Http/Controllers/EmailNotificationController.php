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
        $email_notifications = EmailSequenceEmail::where('user_id', auth()->id())->get();

        if(!$email_notifications){
            return ApiResponse::error([],"Integration not found");
        }
        return ApiResponse::successObject(EmailSequenceResource::collection($email_notifications), 'Loaded successfully', Response::HTTP_OK);
    }
}
