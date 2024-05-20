<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta name="color-scheme" content="light" />
        <meta name="supported-color-schemes" content="light" />
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                color: #111322;

                font-family: 'Inter', sans-serif;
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
            p {
                font-size: 14px !important;
                color: #556575 !important;
            }

            .text-center {
                text-align: center;
            }

            .py-8 {
                padding-top: 2rem;
                padding-bottom: 2rem;
            }

            .px-8 {
                padding-left: 2rem;
                padding-right: 2rem;
            }

            .mx-auto {
                margin-left: auto;
                margin-right: auto;
            }

            .max-w-\[526px\] {
                max-width: 526px;
            }

            .bg-white {
                background-color: #ffff;
            }

            .border-base-30 {
                border-color: rgb(220, 223, 234, 1);
            }

            .rounded-lg {
                border-radius: 0.5rem;
            }

            .mt-4 {
                margin-top: 1rem;
            }

            .space-y-4 > :not([hidden]) ~ :not([hidden]) {
                margin-top: 1rem;
                margin-bottom: 0;
            }

            .text-primary-100 {
                color: rgba(42, 133, 255, 1);
            }

            .max-w-\[470px\] {
                max-width: 470px;
            }

            .text-xs {
                font-size: 0.75rem;
                line-height: 1.5;
            }

            .text-sm {
                font-size: 0.875rem;
                line-height: 1.42;
            }

            .mt-10 {
                margin-top: 2.5rem;
            }

            .mt-4 {
                margin-top: 1rem;
            }

            .text-base-100 {
                color: rgab(17, 19, 34, 1);
            }

            .p-8 {
                padding: 2rem;
            }
            .text-base-70 {
                --tw-text-opacity: 1;
                color: rgba(74, 85, 120, 1);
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
                        <header class="mt-10">
                            <h1 class="text-center">
                                <a
                                    href=""
                                    target="_blank"
                                    rel="noopener noreferrer nofollow"
                                    class="inline-block"
                                >
                                    <img
                                        width="auto"
                                        height="32"
                                        class=""
                                        src="https://saas.codewingproducts.com/images/TravelSassLogoMain.svg"
                                        alt="Excurlo logo"
                                    />
                                </a>
                            </h1>
                        </header>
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
                                                class="p-8 text-sm bg-white border-base-30 rounded-lg space-y-4"
                                            >
                                                {{ Illuminate\Mail\Markdown::parse($basic_info["body"]) }}
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <x-mail::footer>
                            <table
                                style="
                                    margin-top: 16px;
                                    margin-bottom: 10px;
                                    color: #4a5578;
                                "
                                width="100%"
                                align="center"
                                cellpadding="0"
                                cellspacing="0"
                                role="presentation"
                            >
                                <td
                                    class="default-header-color body"
                                    width="100%"
                                    cellpadding="0"
                                    cellspacing="0"
                                    style="
                                        border: hidden !important;
                                        font-size: 14px;
                                    "
                                >
                                    <p
                                        class="text-center max-w-[470px] mx-auto"
                                    >
                                        This is an automated email. You are
                                        receiving this email because you booked
                                        a tour on our website.
                                    </p>
                                    <p class="text-center">
                                        © 2024
                                        <a
                                            class="text-primary-100"
                                            style="color: rgba(42, 133, 255, 1)"
                                            href=""
                                        >
                                            Excurlo
                                        </a>
                                        . All rights reserved.
                                    </p>
                                </td>
                            </table>
                        </x-mail::footer>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
