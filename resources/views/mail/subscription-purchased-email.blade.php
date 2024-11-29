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
                        Dear {{ $notifiable->first_name ?? '' }},
                    </p>
                    <div class="mt-8">
                        Congratulations! Your purchase of the {{ optional($subscription->plan)->title ?? '' }} was successful, and your subscription is now active.
                    </div>
                    <div class="mt-8">
                        <strong>Payment Method</strong>: Stripe <br>
                        <strong>Total amount: </strong>: {{$subscription->amount}}<br>
                        <strong>Status</strong>: Paid
                    </div>
                    <div class="mt-8">
                        If you have any questions or need assistance, our dedicated <a href="https://tripcart.com/support/">support team</a> is eager to welcome you. Please feel free to contact us at any time at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Welcome to the {{$appName}} family!
                        <br />
                        <strong>
                            {{ config('app.name') ?? 'Tripcart' }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
