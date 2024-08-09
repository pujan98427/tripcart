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
                        Congratulations on subscribing to {{ optional($subscription->plan)->title ?? '' }}!
                        We are thrilled to have you as a premium member and look forward to helping you take your travel business to new heights.
                    </div>

                    <div class="mt-8">
                        Our dedicated support team is here to ensure you get the most out of your premium subscription.
                        If you have any questions or need help, don’t hesitate to contact us at {{ config('travel-sass.support_email') }}.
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
