<?php

namespace App\Http\Controllers;

use App\Enums\TriggerType;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use App\Models\EmailSequenceEmail;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Email\EmailSequenceResource;
use App\Services\Email\TestEmailFormatService;
use Illuminate\Support\Facades\Notification;
use Spatie\FlareClient\Api;

class EmailNotificationController extends Controller
{
    public function index(Request $request)
    {
        $admin_email_notifications = EmailSequenceEmail::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->whereType('admin')->get();
        $customer_email_notifications = EmailSequenceEmail::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->whereType('customer')->get();

        if(!$admin_email_notifications && !$customer_email_notifications){
            return ApiResponse::error([],"Notifications not found");
        }
        return ApiResponse::successObject([
                                            'admin_email_notifications'=>EmailSequenceResource::collection($admin_email_notifications),
                                            'customer_email_notifications'=>EmailSequenceResource::collection($customer_email_notifications),
                                        ], 'Loaded successfully', Response::HTTP_OK);
    }

    public function store(Request $reqest)
    {
        $reqest->validate([
            'type' => 'required|in:admin,customer',
            'name' => 'required|string',
            'subject' => 'required|string',
            'body' => 'required|string',
        ]);
        $email_notification = EmailSequenceEmail::updateOrCreate([
            'user_id' => auth()->id(),
            'id'=>$reqest->id,
            'agency_id' => auth()->user()->agency_id,
        ],[
            'user_id' => auth()->id(),
            'agency_id' => auth()->user()->agency_id,
            'type' => $reqest->type=='admin'?'admin':'customer',
            'name' => $reqest->name,
            'subject' => $reqest->subject,
            'body' => $reqest->body,
            'is_scheduled' => $reqest->is_scheduled,
            'trigger' => TriggerType::BookingConfirmed->value,
            'trigger_timing' => $reqest->trigger_timing?:'after',
            'trigger_duration' => $reqest->trigger_duration?:'1',
            'trigger_unit' => $reqest->trigger_unit?:'minute',
            'is_active' => $reqest->is_active,
        ]);
        return ApiResponse::successObject($email_notification, 'Email notification created successfully', Response::HTTP_CREATED);
    }

    public function sendTestEmail(Request $request, $notification_id)
    {
        $notification = EmailSequenceEmail::where('id', $notification_id)->where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
        if (!$notification) {
            return ApiResponse::error([], 'Email notification not found', Response::HTTP_NOT_FOUND);
        }else{
            $testEmail = null;
            if ($request->has('email') && !empty($request->email)) {
                $testEmail = $request->email;
            }
            TestEmailFormatService::sendEmail($notification, $testEmail);
            return ApiResponse::successObject([], 'Test email sent successfully', Response::HTTP_OK);
        }
    }

    public function destroy($notification_id)
    {
        $notification = EmailSequenceEmail::where('id', $notification_id)->where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
        if ($notification) {
            $notification->delete();
            return ApiResponse::success([], 'Email notification deleted successfully', Response::HTTP_OK);
        }else{
            return ApiResponse::error([], 'Email notification not found', Response::HTTP_NOT_FOUND);
        }
    }
}
