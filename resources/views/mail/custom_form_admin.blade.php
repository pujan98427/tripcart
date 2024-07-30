@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <h1>
                        Hello Admin,
                    </h1>
                    <div class="mt-8">
                        Form submission received from {{ $mailData["name"] }}.
                    </div>
                    <div class="mt-4">
                        Here's a summary of the information provided:
                        @foreach($mailData as $key => $value)
                            @if(!in_array($key, ["_token", "name", "email", "custom_form_id", "g-recaptcha-response"]))
                                <div class="mt-2">
                                    <strong>
                                        {{ ucwords($key) }} :
                                    </strong>
                                    {{ is_array($value) ? implode(", ", $value) :  $value }}
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ $mailSetting["from_address"] }}
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
