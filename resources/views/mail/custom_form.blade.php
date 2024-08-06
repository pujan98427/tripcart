@extends("mail.partials.layout")
@section("body")
    <table
        class="inner-body"
        align="center"
        width="570"
        cellpadding="0"
        cellspacing="0"
        role="presentation"
    >
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    @php
                        $emailMessage = $mailSetting["email_message"];
                        $name = $mailData["name"];
                        $nameParts = explode(" ", $name);
                        if (str_contains($emailMessage, "{full_name}")) {
                            $emailMessage = str_replace("{full_name}", $name, $emailMessage);
                        }
                        if (str_contains($emailMessage, "{first_name}")) {
                            $emailMessage = str_replace("{first_name}", $nameParts[0], $emailMessage);
                        }
                        if (str_contains($emailMessage, "{last_name}")) {
                            $lastName = $nameParts[count($nameParts) - 1];
                            $emailMessage = str_replace("{last_name}", $lastName, $emailMessage);
                        }
                        if(str_contains($emailMessage, "{inquiry_content}")) {
                            $emailMessage = str_replace("{inquiry_content}", "", $emailMessage);
                            $emailMessage .= "<div class='mt-4'>
                                <ul>";
                            foreach($mailData as $key => $value) {
                                if(!in_array($key, ["_token", "name", "email", "custom_form_id", "g-recaptcha-response"])) {
                                    $emailMessage .= "<li>
                                        <strong>
                                            ".ucwords($key)." :
                                        </strong>
                                        ".(is_array($value) ? implode(", ", $value) :  $value)."
                                    </li>";
                                }
                            }
                            $emailMessage .= "</ul>
                            </div>";
                        }
                    @endphp
                    {!! $emailMessage !!}
                    <div class="mt-4">
                        If you have any questions or need assistance, our
                        support team is here to help. Reach out to us at
                        {{ $mailSetting["reply_to"] }}.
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
