<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>{{ config("app.name") }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta name="color-scheme" content="light" />
        <meta name="supported-color-schemes" content="light" />
        <style>
            body {
                background-color: #edf2f7;
            }
            .mt-8 {
                margin-top: 2rem;
            }
            .mt-10 {
                margin-top: 2.5rem ;
            }
            .mt-4 {
                margin-top: 1rem ;
            }
            .text-sm {
                font-size: 0.875rem ;
                line-height: 1.42;
            }
            .p-8 {
                padding: 2rem;-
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
                        style="padding: 8px"
                        width="100%"
                        cellpadding="0"
                        cellspacing="0"
                        role="presentation"
                    >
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
                                                    {{ $admin->first_name }},
                                                </div>
                                                <div class="mt-8">
                                                    {{ $user->first_name }} has
                                                    successfully joined your
                                                    team. You have provided
                                                    <strong>
                                                        {{ $roles }}
                                                    </strong>
                                                    role.
                                                    <div class="mt-4 text-sm">
                                                        If you haven’t added this
                                                        user, please login to your
                                                        dashboard and remove the
                                                        user.

                                                    </div>
                                                </div>
                                                <div class="mt-8">
                                                    Best regards,
                                                    <br />
                                                    <strong>
                                                        {{ config("app.name") }}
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
                <td
                    class="body"
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    style="border: hidden !important"
                >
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
