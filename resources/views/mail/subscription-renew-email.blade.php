@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <h1>
                        Dear
                        {{ $notifiable->first_name ?? '' }},
                    </h1>
                    <div class="mt-8">
                        This is a payment receipt for Invoice {{ $subscription->invoice ?? '' }} sent on {{ $subscription->created_at ?? '' }}.
                    </div>
                    <div class="mt-8">
                        <strong>Subscription plan:</strong> {{ optional($subscription->plan)->title ?? '' }}
                        <strong>Payment Method:</strong> Credit Card (MasterCard-5213)
                        <strong>Total Amount:</strong> {{ $subscription->amount ?? '' }}
                        <strong>Status:</strong> {{ ucfirst($subscription->payment_status) ?? '' }}
                    </div>
                    <div class="mt-8">
                        You may review your invoice history at any time by logging in <a href="{{ $dashboardUrl ?? "" }}">to your dashboard</a>.
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ config('app.name') ?? 'TripCart' }}
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
