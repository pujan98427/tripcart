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
                        We noticed that your Tripcart subscription has not been renewed for the past 7 days. As a reminder,
                        your account and website are scheduled for deletion if the subscription is not renewed soon.
                    </div>
                    <div class="mt-8">
                        To prevent your site from being deleted, please renew your subscription as soon as possible.
                    </div>
                    <div class="mt-8">\
                        Subscription plan: {{ $planName ?? '' }}
                        Total Due: {{ $dueAmount ?? '' }}
                        Status: Payment Overdue
                    </div>
                    <div class="mt-4">
                        <a href="#" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank"
                            rel="noopener">
                            Click Here to renew
                        </a>
                    </div>
                    <div class="mt-8">
                        If you have any questions or need assistance, please contact our support team at
                        {{ $supportEmail ?? '' }} . We’re here to help!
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
