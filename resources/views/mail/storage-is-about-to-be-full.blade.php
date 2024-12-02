@extends('mail.partials.layout')
@section('body')
@php
    $appName = config('app.name') ?? 'Tripcart';
@endphp
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Dear {{ $notifiable->first_name??'' }},
                    </p>
                    <div class="mt-8">
                        This email is to notify you that your website’s storage is currently at {{$currentUsage}}% and will be full in a couple of days.
                    </div>
                    <div class="mt-8">
                        Your storage being full means you won't be able to upload files to your website.
                    </div>
                    <div class="mt-8">
                        To get more storage space in your website, consider upgrading to a better plan from our website.
                    </div>
                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('APP_URL').'/account/plans' }}">
                            <strong>
                                Click here to view our payment plans
                            </strong>
                        </a>
                    </div>
                    <div class="mt-8">
                        If you have any questions about your site storage or need any assistance, our <a href="https://tripcart.com/support/">support team</a> is here to help. You can also contact us at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Hope you have a good day,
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
