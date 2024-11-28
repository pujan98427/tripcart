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
                    <div class="mt-8">
                        Congratulations! Your Tripcart account has been successfully registered.
                    </div>
                    <div class="mt-4">
                        We are delighted to have you on board and can't wait to help you create a professional travel booking website.
                        With Tripcart, you're just a few steps away from showcasing your travel and tour services to the world.
                    </div>
                    <div class="mt-4">
                        Next Steps: <br>
                        <ul class="font-semibold">
                            <li>Log In to Your Account: <a href="{{ $dashboardUrl ?? env('HOSTING_DOMAIN').'/login' }}">Click here to login</a></li>
                            <li>Explore Your Dashboard: Get familiar with the tools and features available.</li>
                            <li>Start Building: Start adding your tours and begin customising your website.</li>
                        </ul>
                    </div>

                    <div class="mt-4">
                        If you have any questions or need assistance, our support team is here to help. Reach out to us at  {{ $supportEmail ?? '' }} .
                    </div>
                    <div class="mt-4">
                        Welcome to the {{ config('app.name') ?? 'Tripcart' }} family!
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
