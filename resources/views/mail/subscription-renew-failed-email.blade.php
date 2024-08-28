@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Dear
                        {{ $notifiable->first_name ?? '' }},
                    </p>
                    <div class="mt-8">
                        We regret to inform you that there was an issue processing the payment for your Tripcart subscription {{$operation}}.
                    </div>
                    <div class="mt-8">
                        Subscription plan: {{ $planName ?? '' }}<br/>
                        Total Due: ${{ $billAmount ?? '' }}<br/>
                        Status: Payment Overdue
                    </div>
                    <div class="mt-4">
                        <a href="{{userDomain()}}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Click Here to {{$operation=='renewal'?'Renew':ucfirst($operation)}} Subscription
                        </a>
                    </div>
                    <div class="mt-8">
                        Please review your payment details and try again. You can update your payment information and retry the transaction by logging in to your dashboard.
                    </div>
                    <div class="mt-8">
                        If you need any assistance, please contact our support team at {{ config('travel-sass.support_email') }}. We’re here to help!
                    </div>
                    <div class="mt-8">
                        Please note that if the subscription is not renewed, your site will be deleted in 30 days from now.
                    </div>
                    <div class="mt-8">
                        Best regards,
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
