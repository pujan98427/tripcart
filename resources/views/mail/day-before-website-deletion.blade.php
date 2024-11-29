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
                        We are sorry to inform you that your {{ $appName }} website is set for permanent deletion tomorrow. You can avoid this by upgrading to any one of our payment plans.
                    </div>
                    <div class="mt-8">
                        We offer a range of plans to suit your needs, and we'd be happy to help you find the right one.
                    </div>
                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('APP_URL').'/account/plans' }}">
                            <strong> Click here to view our payment plans  </strong>
                        </a>
                    </div>                 
                    <div class="mt-8">
                        If you have any questions or need assistance, please don't hesitate to reach out to our <a href="https://tripcart.com/support/">support team</a> at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Thank you for choosing {{ $appName }},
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
