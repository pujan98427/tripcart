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
                        We wanted to confirm that your TripCart account has been successfully deleted as per your request.
                        All your data, including your website, has been permanently removed from our system.
                    </div>
                    <h2 class="mt-4">
                        We're Sorry to See You Go
                    </h2>
                    <div class="mt-4">
                        If you have any feedback on your experience with TripCart or if there was anything we could have done better, we would love to hear from you.
                        Your feedback is invaluable in helping us improve our services.
                    </div>
                    <div class="mt-4">
                        <a href="{{ $feedbackUrl ?? '' }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Submit Your Feedback
                        </a>
                    </div>
                    <h2 class="mt-4">
                        Rejoining {{ config('app.name') ?? 'TripCart' }}
                    </h2>
                    <div class="mt-4">
                        Should you decide to rejoin {{ config('app.name') ?? 'TripCart' }} in the future, we would be happy to welcome you back. You can always sign up again and start fresh.
                    </div>
                    <div class="mt-4">
                        Thank you for being a part of the {{ config('app.name') ?? 'TripCart' }} community.
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ config('app.name') ?? 'TripCart' }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
