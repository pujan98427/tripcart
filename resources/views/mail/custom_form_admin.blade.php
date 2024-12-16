@extends('mail.partials.layout', ['hasCustomFooter' => true])
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p style="color: #111322 !important;">
                        Hello {{ $agency->user->first_name }} {{ $agency->user->last_name }},
                    </p>
                    <p class="mt-2" style="color: #111322 !important;">
                        You have received a form submission on {{ $agency->title }}
                    </p>
                    <p class="mt-4" style="color: #111322 !important;"> Here are the details of the submission:</p>
                    <ul class=" " style="list-style-type: none;margin:0; padding:0; color: #111322 !important;">
                        @foreach($mailData as $key => $value)
                            @if(!in_array($key, ["_token", "custom_form_id", "g-recaptcha-response"]))
                                <li class="mt-2">
                                    <strong class="text-base-100" style="color: #111322 !important;">
                                        {{ ucwords($customFormFields[$key]) }} :
                                    </strong>
                                    {{ is_array($value) ? implode(", ", $value) :  $value }}
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    <div class="mt-8" style="color: #111322 !important;">
                        Best regards,
                        <br/>
                        <strong style="color: #111322 !important;">
                            Tripcart Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
