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
                        This is a final reminder that your TripCart subscription has not been renewed for the past 28 days.
                        <strong>Your website is scheduled for deletion in 48 hours if the subscription is not renewed.</strong>
                    </div>
                    <div class="mt-8">
                        To prevent your site from being permanently deleted, please renew your subscription immediately.
                    </div>
                    <div class="mt-8">\
                        Subscription plan: {{ $planName ?? '' }}
                        Total Due: {{ $dueAmount ?? '' }}
                        Status: Payment Overdue
                    </div>
                    <div class="mt-4">
                        <a href="#" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Click Here to renew
                        </a>
                    </div>
                    <div class="mt-8">
                        If you have any questions or need assistance, please contact our support team at  {{ $supportEmail ?? '' }} . We’re here to help!
                    </div>
                    <div class="mt-8">
                        Thank you for your urgent attention to this matter.
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ config('app.name') ?? 'TripCart' }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
