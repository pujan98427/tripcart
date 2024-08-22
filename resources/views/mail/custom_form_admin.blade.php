@extends('mail.partials.layout', ['hasCustomFooter' => true])
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hello {{ $agency->user->first_name }} {{ $agency->user->last_name }},
                    </p>
                    <div class="mt-8">
                        You have received a form submission on {{ $agency->title }}
                    </div>
                    <div class="mt-4">
                        Here are the details of the submission:
                        @foreach($mailData as $key => $value)
                            @if(!in_array($key, ["_token", "custom_form_id", "g-recaptcha-response"]))
                                <div class="mt-2">
                                    <strong>
                                        {{ ucwords($customFormFields[$key]) }} :
                                    </strong>
                                    {{ is_array($value) ? implode(", ", $value) :  $value }}
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br/>
                        <strong>
                            Tripcart Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
