<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailSetting\EmailIntegrationRequest;
use App\Models\EmailIntegration;
use App\Response\ApiResponse;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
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

            $encryption = strtolower($smtpConfig['encryption'] ?? '');
            $from_address = $smtpConfig['from_address'] ?? config('mail.from.address');
            $from_name = $smtpConfig['from_name'] ?? config('mail.from.name');
            $isSsl = $encryption === 'ssl';
            $port = isset($smtpConfig['port']) ? intval($smtpConfig['port']) : ($isSsl ? 465 : 587);
            $smtpTransport = new EsmtpTransport(
                $smtpConfig['host'],
                $port,
                $isSsl
            );
                
            $smtpTransport->setUsername($smtpConfig['username']);
            $smtpTransport->setPassword($smtpConfig['password']);
        } else {
            $mailConfig = config('travel-sass.secondary_smtp_config');
            $from_address = $mailConfig['from_address'] ?? config('mail.from.address');
            $from_name = $mailConfig['from_name'] ?? config('mail.from.name');
            $encryption = strtolower($mailConfig['encryption'] ?? '');
            $isSsl = $encryption === 'ssl';
            $port = isset($mailConfig['port']) ? intval($mailConfig['port']) : ($isSsl ? 465 : 587);
            $smtpTransport = new EsmtpTransport(
                $mailConfig['host'],
                $port,
                $isSsl
            );
            $smtpTransport->setUsername($mailConfig['username']);
            $smtpTransport->setPassword($mailConfig['password']);
        }

        try {
            $mailer = new Mailer(
                'dynamic_smtp',
                app('view'),
                $smtpTransport,
                app('events')
            );
            $mailer->send('mail.test-email', [], function ($message) use ($from_address, $from_name) {
                $message->to(auth()->user()->email)
                    ->subject('Email Configuration Test Successful - Tripcart')
                    ->from($from_address, $from_name);
            });
            return response()->json(['status' => 'success', 'message' => 'Email sent successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 'message' => $e->getMessage(), 'error' => $e->getMessage()
            ], 400);
        }
    }

}
