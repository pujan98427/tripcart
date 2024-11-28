@extends('mail.partials.layout')
@section('body')
@php
    $appName = config('app.name') ?? 'Tripcart';
@endphp
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Dear {{ $notifiable->first_name??'' }},
                    </p>
                    <div class="mt-8">
                        We noticed that your trial just ended yesterday. Hope you enjoyed using {{ $appName }} to create, manage, and grow your business offerings.
                    </div>
                    <div class="mt-8">
                        Consider one of our affordable plans to get your site back.
                    </div>
                    <div class="mt-8" style="text-align: center;">
                        <a href="{{ env('HOSTING_DOMAIN').'/account/plans' }}">
                            <strong> Click here for our Payment Plans  </strong>
                        </a>
                    </div>                 
                    <div class="mt-8">
                        Feel free to contact our <a href="https://tripcart.com/support/">support team</a> with questions you have or assistance you need at <a href="mailto:{{ config('travel-sass.support_email') }}"> {{ config('travel-sass.support_email') }} </a>
                    </div>
                    <div class="mt-8">
                        Looking forward to having you back on board,
                        <br />
                        <strong>
                            {{ $appName }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
