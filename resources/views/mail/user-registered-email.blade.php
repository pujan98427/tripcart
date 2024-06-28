@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <h1>
                        Hello
                        {{ $notifiable->first_name ?? '' }},
                    </h1>
                    <div class="mt-8">
                        Welcome to {{config('app.name' ?? 'TripCart')}}! We're excited to have you join our community of travel enthusiasts and professionals.
                    </div>
                    <div class="mt-4">
                        To complete your registration and activate your account, please verify your email address by clicking the link below:
                    </div>
                    <div class="mt-4">
                        <a href="{{ $url ?? '' }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Verify Email Address
                        </a>
                    </div>
                    <div class="mt-4">
                        This link will be valid for 24 hours. After this period, you will need to request a new verification link.
                    </div>
                    <div class="mt-4">
                        If you have any questions or need assistance, our support team is here to help. Reach out to us at support@tripcart.com.
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ config("app.name", 'TripCart') }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
