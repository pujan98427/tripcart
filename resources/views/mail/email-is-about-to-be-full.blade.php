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
                        We're reaching out to notify you that your email storage is currently at {{$currentUsage}}% and may reach its limit in just a few days.
                    </div>
                    <div class="mt-8">
                        To ensure uninterrupted email communication with your customers, we recommend reviewing your storage. You can either upgrade to a better plan or use your own email integration.
                    </div>
                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('APP_URL').'/account/plans' }}">
                            <strong>
                                Click here to upgrade your payment plan
                            </strong>
                        </a>
                    </div>
                    <div class="mt-8">
                        To learn more about using your own email integration contact our <a href="https://tripcart.com/support/">support team</a> at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Warm Wishes,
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
