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
                        We regret to inform you that your Tripcart website has been deleted due to the non-renewal of your subscription.

                    </div>
                    <div class="mt-4">
                        Despite multiple reminders, we did not receive a renewal payment, and as a result, your account and associated website have been permanently removed from our system.
                    </div>
                    <div class="mt-4">
                        If you wish to restore your website, please contact our support team at {{ $supportEmail }} within 48 hours. We will assist you with the available options.
                    </div>
                    <div class="mt-4">
                        We understand that this may be an inconvenience, and we are here to help you in any way we can. Thank you for your understanding.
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
