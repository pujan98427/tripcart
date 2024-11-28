@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Dear {{ $notifiable->first_name??'' }},
                    </p>
                    <div class="mt-8">
                        Your free trial comes to an end in {{$trial_ends_at}} - that’s in 7 days!
                    </div>
                    <div class="mt-8">
                        We hope you have gotten to know the potential benefits {{ config('app.name') ?? 'Tripcart' }} offers your business. To keep the website you created live, you will need to upgrade to a paid plan.
                    </div>

                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('HOSTING_DOMAIN').'/account/plans' }}">
                            <strong>
                                Explore our affordable plans
                            </strong>
                        </a>
                    </div>

                    <div class="mt-8">
                        Please note that without an active subscription your site will be permanently deleted 30 days after your trial ends.
                    </div>

                    <div class="mt-8">
                        Need help choosing the right plan? Our <a href="https://tripcart.com/support/">support team</a> is here for your assistance: <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Happy to help you stay connected,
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
