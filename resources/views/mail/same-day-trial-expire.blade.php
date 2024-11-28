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
                        Your {{ config('app.name') ?? 'Tripcart' }} trial ends today. To prevent your site from being deleted, please consider upgrading your subscription within the next 30 days.
                    </div>
                    <div class="mt-8">
                        <strong>
                            Trial Expiry Date: {{$trial_ends_at}}
                        </strong>
                    </div>
                    <div class="mt-8">
                        Upgrade to one of {{ config('app.name') ?? 'Tripcart' }}’s affordable paid plans to keep your site from deleting.
                    </div>
                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('HOSTING_DOMAIN').'/account/plans' }}">
                            <strong> Click here to upgrade to the paid version </strong>
                        </a>
                    </div>
                    <div class="mt-8">
                        If you have any questions or want assistance, contact our <a href="https://tripcart.com/support/">support team</a> at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Hope to see you soon,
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
