@extends('mail.partials.layout')
@section('body')
@php
    $agencyName = $agency->title;
@endphp
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Dear {{ $notifiable->name??'' }},
                    </p>
                    <div class="mt-8">
                        Welcome to {{$agencyName}}! We're excited to have you join our community of travel enthusiasts and professionals.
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
                            {{ $agencyName }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
