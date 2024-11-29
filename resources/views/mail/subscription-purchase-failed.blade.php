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
                        We wanted to let you know that there was an issue processing your recent payment for {{$appName}}. Your subscription has not yet been activated because your payment didn't go through.
                    </div>
                    <div class="mt-8">
                        <strong>Status</strong>: Payment Failed <br>
                        <strong>Due Amount</strong>: {{$billAmount}}
                    </div>
                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('APP_URL').'/account/plans' }}">
                            <strong> Click here to retry your payment </strong>
                        </a>
                    </div>                 
                    <div class="mt-8">
                        Feel free to contact our <a href="https://tripcart.com/support/">support team</a> if you want to learn more about why your payment failed at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        We hope to get you back on track soon! <br>
                        Thank you for your attention.
                    </div>
                    <div class="mt-8">
                        Best Regards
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
