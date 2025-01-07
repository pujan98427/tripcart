@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hi
                        {{ $notifiable->first_name ?? '' }},
                    </p>
                    <div class="mt-8">
                        Welcome to {{config('app.name' ?? 'Tripcart')}}! Please verify your email to complete your registration and activate your account:
                    </div>
                    <div class="mt-4">
                        <a href="{{ $url ?? '' }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Verify Email Address
                        </a>
                    </div>
                    <div class="mt-4">
                        This link is valid for 24 hours. Need help? Contact us at {{config('travel-sass.support_email')}}.
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ config("app.name", 'Tripcart') }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
