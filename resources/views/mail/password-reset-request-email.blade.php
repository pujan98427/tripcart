@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hello
                        {{ $notifiable->first_name ?? '' }},
                    </p>
                    <div class="mt-4">
                        We received a request to reset the password for your Tripcart account. If you did not make this request, please disregard this email.
                        If you did request a password reset, please follow the instructions below to regain access to your account.
                        To reset your password, click on the link below:
                    </div>
                    <div class="mt-4">
                        <a href="{{ $url }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Reset Password Link
                        </a>
                    </div>
                    <div class="mt-4">
                        This link will be valid for 60 minutes. After this period, you will need to request a new password reset.
                    </div>
                    <div class="mt-4">
                        If you encounter any issues or have any questions, feel free to contact our support team at {{ $supportEmail ?? '' }} . We are here to assist you.
                    </div>
                    <div class="mt-4">
                        Thank you for choosing  {{ config('app.name') ?? 'Tripcart' }}. We look forward to helping you create and manage your professional travel booking website.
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
