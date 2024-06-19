<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>{{ config("app.name") }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta name="color-scheme" content="light" />
        <meta name="supported-color-schemes" content="light" />
        <style>
            body{
                background-color: #edf2f7;
            }
            .mt-8 {
                margin-top: 2rem;
            }
            .mt-10 {
                margin-top: 2.5rem /* 40px */;
            }
            .mt-4 {
                margin-top: 1rem /* 16px */;
            }
            .text-sm {
                font-size: 0.875rem /* 14px */;
                line-height: 1.42;
            }
            .bg-white {
                background-color: #ffff;
            }
            .border-base-30 {
                border-color: rgb(220, 223, 234);
            }
            .rounded-lg {
                border-radius: 0.5rem /* 8px */;
            }
            @media only screen and (max-width: 600px) {
                .inner-body {
                    width: 100% !important;
                }

                .footer {
                    width: 100% !important;
                }
            }

            @media only screen and (max-width: 500px) {
                .button {
                    width: 100% !important;
                }
            }
        </style>
    </head>
    <body>
        <table
            class="wrapper"
            width="100%"
            cellpadding="0"
            cellspacing="0"
            role="presentation"
        >
            <tr>
                <td align="center">
                    <table
                        class="content"
                        width="100%"
                        cellpadding="0"
                        cellspacing="0"
                        role="presentation"
                    >
                        {{-- {{ config('app.name') }} --}}
                        <header
                            class="mt-10 mb-6 max-w-[526px] mx-auto max-h-[150px] overflow-hidden"
                        >
                            <h1 class="text-center">
                                <a
                                    href=""
                                    target="_blank"
                                    rel="noopener noreferrer nofollow"
                                    class="inline-block"
                                >
                                    <img
                                        width="526"
                                        height="150"
                                        class=""
                                        src="/images/TravelSassLogoPng.png"
                                        alt="Tripcart logo"
                                    />
                                </a>
                            </h1>
                        </header>
                        <!-- Email Body -->
                        <tr>
                            <td
                                class="body"
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                style="border: hidden !important"
                            >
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
                                            <div
                                                class="p-8 text-sm bg-white border-base-30 rounded-lg"
                                            >
                                                <div>
                                                    Hello
                                                    {{ $user->first_name }} ,
                                                </div>
                                                <div class="mt-8">
                                                    {{ $authUser->first_name }}
                                                    has invited you to join
                                                    {{ $agency->title }}.
                                                </div>
                                                <div class="mt-4">
                                                    <a
                                                        href="{{ $url }}"
                                                        class="font-semibold block text-[rgb(var(--primary-color-100))]"
                                                        target="_blank"
                                                        rel="noopener"
                                                    >
                                                        Click here to join
                                                    </a>
                                                </div>
                                                <div class="mt-8">
                                                    Best regards,
                                                    <br />
                                                    <strong>
                                                        {{ $agency->title }}
                                                    </strong>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table
                        class="footer"
                        align="center"
                        width="570"
                        cellpadding="0"
                        cellspacing="0"
                        role="presentation"
                    >
                        <tr>
                            <td
                                class="content-cell"
                                align="center"
                                style="margin-top: 16px"
                            >
                                <p style="margin-top: 16px; color: #3e3e3e">
                                    This is an automated email from
                                    {{ config("app.name") }}. Please do not
                                    reply to this email.
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
