@extends('mail.partials.layout')
@section('body')
@php
    $appName = config('app.name') ?? 'Tripcart';
@endphp
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Dear {{ $notifiable->first_name??'' }},
                    </p>
                    <div class="mt-8">
                        We hope you're doing well! This is a reminder that your website with {{ $appName }} is scheduled to be deleted in just 7 days.
                    </div>
                    <div class="mt-8">
                        To prevent this from happening please consider upgrading your subscription. By upgrading, you can ensure your website stays live and fully functional.
                    </div>
                    <div class="mt-8">
                        Check out our affordable payment plans to choose the subscription that fits your needs.
                    </div>
                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('APP_URL').'/account/plans' }}">
                            <strong> Click here to see payment plans </strong>
                        </a>
                    </div>                 
                    <div class="mt-8">
                        If you have any questions or need assistance, feel free to reach out to our <a href="https://tripcart.com/support/">support team</a> at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        We look forward to helping you keep your site active,
                        <br />
                        <strong>
                            {{ $appName }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
