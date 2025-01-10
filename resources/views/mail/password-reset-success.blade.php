@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hello
                        {{ $user->first_name ?? '' }},
                    </p>
                    <div class="mt-8">
                        We wanted to let you know that your Tripcart account password has been successfully reset. You can
                        now log in to your account using your new password.
                    </div>
                    <div class="mt-4">
                        <a href="{{ env('APP_URL') . '/login' }}"
                            class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Log In to Your Account
                        </a>
                    </div>
                    <div class="mt-4">
                        If you encounter any issues or have any questions, feel free to contact our support team at
                        {{config('travel-sass.support_email')}}. We are here to assist you.
                    </div>
                    <div class="mt-4">
                        Thank you for choosing TripCart. We look forward to helping you create and manage your professional
                        travel booking website.
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ config('app.name', 'Tripcart') }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
