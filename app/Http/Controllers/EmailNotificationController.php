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
        $admin_email_notifications = EmailSequenceEmail::where('agency_id', userAgency('id'))->whereType('admin')->get();
        $customer_email_notifications = EmailSequenceEmail::where('agency_id', userAgency('id'))->whereType('customer')->get();

        if(!$admin_email_notifications && !$customer_email_notifications){
            return ApiResponse::error([],"Notifications not found");
        }
        return ApiResponse::successObject([
                                            'admin_email_notifications'=>EmailSequenceResource::collection($admin_email_notifications),
                                            'customer_email_notifications'=>EmailSequenceResource::collection($customer_email_notifications),
                                        ], 'Loaded successfully', Response::HTTP_OK);
    }

    public function store(Request $request)
    {
        $agency = userAgency();
        $request->validate([
            'type' => 'required|in:admin,customer',
            'name' => 'required|string',
            'subject' => 'required|string',
            'body' => 'required|string',
            'trigger_timing' => 'required|string',
            'trigger_duration' => 'required|numeric',
            'trigger_unit' => 'required|string',
        ]);
        $email_notification = EmailSequenceEmail::updateOrCreate([
            'id'=>$request->id,
            'agency_id' => $agency->id,
        ],[
            'user_id' => auth()->id(),
            'agency_id' => $agency->id,
            'type' => $request->type=='admin'?'admin':'customer',
            'name' => $request->name,
            'subject' => $request->subject,
            'body' => $request->body,
            'is_scheduled' => $request->is_scheduled,
            'trigger' => $request->trigger??TriggerType::BookingConfirmed->value,
            'trigger_timing' => $request->trigger_timing?:'after',
            'trigger_duration' => $request->trigger_duration?:'1',
            'trigger_unit' => $request->trigger_unit?:'minute',
            'is_active' => $request->is_active,
        ]);
        return ApiResponse::successObject($email_notification, 'Email notification created successfully', Response::HTTP_CREATED);
    }

    public function sendTestEmail(Request $request, $notification_id)
    {
        $notification = EmailSequenceEmail::where('id', $notification_id)->where('agency_id', userAgency('id'))->first();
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
        $notification = EmailSequenceEmail::where('id', $notification_id)->where('agency_id', userAgency('id'))->first();
        if ($notification) {
            $notification->delete();
            return ApiResponse::success([], 'Email notification deleted successfully', Response::HTTP_OK);
        }else{
            return ApiResponse::error([], 'Email notification not found', Response::HTTP_NOT_FOUND);
        }
    }
}
