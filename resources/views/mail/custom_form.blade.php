@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <h1>
                        Hello
                        {{ $mailData["name"] }},
                    </h1>
                    <div class="mt-8">
                        Thanks for reaching out to us. We're excited to have you on board!
                    </div>
                    <div class="mt-4">
                        Here's a summary of the information you provided:
                        @foreach($mailData as $key => $value)
                            @if(!in_array($key, ["_token", "name", "email", "custom_form_id"]))
                                <div class="mt-2">
                                    <strong>
                                        {{ $key }}:
                                    </strong>
                                    {{ is_array($value) ? implode(", ", $value) :  $value }}
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <div class="mt-4">
                        If you have any questions or need assistance, our support team is here to help. Reach out to us
                        at {{ $mailSetting["reply_to"] }}.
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
