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
                        We’re pleased to inform you that your {{ optional($subscription->plan)->title ?? '' }} subscription has been renewed successfully. Thank you for continuing to trust us.
                    </div>
                    <div class="mt-8">
                        <strong>Payment Method</strong>: Stripe <br>
                        <strong>Total Paid: </strong>: {{$subscription->amount}}<br>
                        <strong>Status</strong>: Renewed
                    </div>
                    <div class="mt-8">
                        For any further questions, please do not hesitate to reach out to our <a href="https://tripcart.com/support/">support team</a> at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Thank you very much,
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
