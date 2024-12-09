@extends('mail.partials.layout')
@section('body')
@php
    $agencyName = $agency->title;
@endphp
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>Hello {{ explode(' ', $notifiable->name)[0] }},</p>
                    <div class="mt-8">
                        We’ve received a request to change the password for your account. If you initiated this request, please click the link below to reset it:
                    </div>
                    <div class="mt-4">
                        <a href="{{ $url ?? '' }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Click here to reset your password
                        </a>
                    </div>
                    <div class="mt-4">
                        If you didn’t request a password reset, you can safely ignore this email. Your account remains secure.
                    </div>
                    <div class="mt-4">
                        Or if you have any concerns or questions about this, feel free to contact us @[email].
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
