@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hello
                        {{ $name ?? '' }},
                    </p>
                    <div class="mt-8">
                        We noticed that you recently updated your email address. To keep your account secure and ensure uninterrupted service, we need you to verify this new email address.
                    </div>
                    <div class="mt-4">
                        <a href="{{ $verificationUrl ?? '' }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Click here to verify new email
                        </a>
                    </div>
                    <div class="mt-4">
                        <strong>Important</strong>: This link will expire in an hour. If it expires, you can request a new verification link.
                    </div>
                    <div class="mt-4">
                        If you did not request to change your email or have any questions about Tripcart, contact us at <a href="mailto:support@tripcart.com">support@tripcart.com</a> or create a <a href="http://tripcart.com/support" target="_blank" rel="noopener noreferrer">support ticket.</a>
                    </div>
                    <div class="mt-8">
                        Thanks for your attention.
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

