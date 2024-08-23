@extends('mail.partials.layout', ['hasCustomFooter' => true])

@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hello Admin,
                    </p>
                    <div class="mt-8">
                        The following customer requested a new payment gateway for Tripcart.
                    </div>
                    <div class="mt-4">
                        Here are the details:
                        <div class="mt-2">
                            <strong>Payment Gateway:</strong> {{ $appName }}
                        </div>
                        <div class="mt-2">
                            <strong>Website:</strong> <a href="{{$appWebsite}}">{{ $appWebsite }}</a>
                        </div>
                        <div class="mt-2">
                            <strong>Message:</strong> {{ $messages }}
                        </div>
                        <div class="mt-2">
                            ------------------------------------------
                        </div>
                        <div class="mt-2">
                            <strong>Agency:</strong> {{ $agency->title }}
                        </div>
                        <div class="mt-2">
                            <strong>Name:</strong> {{ $agency->user->fullname }}
                        </div>
                        <div class="mt-2">
                            <strong>Email:</strong> {{ $agency->user->email }}
                        </div>
                        <div class="mt-2">
                            <strong>Site URL:</strong> {{ $agency->custom_domain ?? $agency->sub_domain }}
                        </div>
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>{{$agency->user->fullname}}</strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection

