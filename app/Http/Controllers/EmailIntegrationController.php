<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailSetting\EmailIntegrationRequest;
use App\Models\EmailIntegration;
use App\Response\ApiResponse;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;

class EmailIntegrationController extends Controller
{
    public function index()
    {
        $userIntegration = EmailIntegration::select([
            'integration_type', 'sender_name', 'sender_email'
        ])->where("agency_id", userAgency('id'))->first();

        if (!$userIntegration) {
            return ApiResponse::error([], "Integration not found");
        }

        return ApiResponse::success(['user_detail' => $userIntegration], "Integration found");
    }

    public function store(EmailIntegrationRequest $request)
    {
        $agency           = userAgency();
        $emailIntegration = EmailIntegration::updateOrCreate([
            'agency_id' => $agency->id,
        ], [
            'user_id'          => auth()->id(),
            'agency_id'        => $agency->id,
            'integration_type' => $request->integration_type,
            'sender_name'      => $request->sender_name,
            'sender_email'     => $request->sender_email,
        ]);

        if ($request->integration_type == 'brevo') {
            auth()->user()->brevo()->updateOrCreate([
                'agency_id' => $agency->id,
            ], [
                'user_id'   => auth()->id(),
                'agency_id' => $agency->id,
                'api_key'   => $request->integration_data['api_key'],
                'list_id'   => $request->integration_data['list_id'],
            ]);
        } elseif ($request->integration_type == 'other') {
            userAgency()->smtp()->updateOrCreate([
                'agency_id' => $agency->id,
            ], [
                'user_id'   => auth()->id(),
                'agency_id' => $agency->id,
                'host'      => $request->integration_data['host'],
                'port'      => $request->integration_data['port'],
                'username'  => $request->integration_data['username'],
                'password'  => $request->integration_data['password'],
                'encryption' => $request->integration_data['encryption'],
            ]);
            // add sendGrid after adding it
        } elseif ($request->integration_type == 'sendgrid') {
            auth()->user()->sendgrid()->updateOrCreate([
                'agency_id' => $agency->id,
            ], [
                'user_id'   => auth()->id(),
                'agency_id' => $agency->id,
                'api_key'   => $request->integration_data['api_key'],
            ]);
        } elseif ($request->integration_type == 'custom') {
            return ApiResponse::success([], "Saved Successfully");
        } else {
            auth()->user()->brevo()->updateOrCreate([
                'agency_id' => $agency->id,
            ], [
                'user_id'   => auth()->id(),
                'agency_id' => $agency->id,
                'api_key'   => $request->integration_data['api_key'],
                'list_id'   => $request->integration_data['list_id'],
            ]);
        }

        return ApiResponse::success([], "Saved Successfully");
    }

    public function testEmailConfig(EmailIntegrationRequest $request)
    {
        $userIntegration = EmailIntegration::select([
            'integration_type', 'sender_name', 'sender_email'
        ])->where('agency_id', auth()->user()->agency_id)->first();

        $isOtherIntegration = ($userIntegration && $userIntegration->integration_type == 'other') || ($request->integration_type == 'other');
        if ($isOtherIntegration) {
            $smtpConfig = $request->integration_data ?? auth()->user()->agency->smtp?->toArray();
            Config::set('mail.mailers.smtp.host', $smtpConfig["host"]);
            Config::set('mail.mailers.smtp.port', $smtpConfig["port"]);
            Config::set('mail.mailers.smtp.username', $smtpConfig["username"]);
            Config::set('mail.mailers.smtp.password', $smtpConfig["password"]);
            Config::set('mail.mailers.smtp.encryption', $smtpConfig["encryption"]);
            Config::set('mail.from.address', $request->sender_email ?? auth()->user()->email);
            Config::set('mail.from.name', $request->sender_name ?? auth()->user()->name);
        } else {
            $mailConfig = config('travel-sass.secondary_smtp_config');
            Config::set('mail.mailers.smtp', $mailConfig);
        }

        try {
            Mail::send('mail.test-email', [], function ($message) {
                $message->to(auth()->user()->email)
                    ->subject('Email Configuration Test Successful - Tripcart')
                    ->from(config('mail.from.address'), config('mail.from.name'));
            });
            //reset config
            $defaultConfig = Config::get('mail.mailers.smtp');
            Config::set('mail.mailers.smtp', $defaultConfig);
            Config::set('mail.from', [
                'address' => env('MAIL_FROM_ADDRESS'),
                'name' => env('MAIL_FROM_NAME'),
            ]);
            return response()->json(['status' => 'success', 'message' => 'Email sent successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 'message' => $e->getMessage(), 'error' => $e->getMessage()
            ], 400);
        }
    }

}
