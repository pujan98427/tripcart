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
            .[rgb(var(--base-color-80))] {
                --tw-text-opacity: 1;
                color: rgba(74, 85, 120, 1);
            }
            .max-w-\[590px\] {
                max-width: 590px;
            }

            .mx-auto {
                margin-left: auto;
                margin-right: auto;
            }

            .bg-primary-10 {
                background-color: rgba(242, 247, 252, 1);
            }
            .no-underline {
                text-decoration-line: none;
            }
            .px-4 {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .p-8 {
                padding: 2rem;
            }

            .px-6 {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            .py-8 {
                padding-top: 2rem;
                padding-bottom: 2rem;
            }

            .p-4 {
                padding: 1rem;
            }

            img {
                max-width: 100%;
            }

            .max-w-\[211px\] {
                max-width: 211px;
            }

            .w-full {
                width: 100%;
            }

            .mt-6 {
                margin-top: 1.5rem;
            }

            .mb-8 {
                margin-bottom: 2rem;
            }

            .mt-4 {
                margin-top: 1rem;
            }

            .mt-5 {
                margin-top: 1.25rem;
            }
            .my-6 {
                margin-top: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .mb-6 {
                margin-bottom: 1.5rem;
            }

            .my-0 {
                margin-top: 0px;
                margin-bottom: 0px;
            }

            .my-8 {
                margin-top: 2rem;
                margin-bottom: 2rem;
            }

            .mt-1 {
                margin-top: 0.25rem;
            }

            .mt-2 {
                margin-top: 0.5rem;
            }

            .mt-3 {
                margin-top: 0.75rem;
            }

            .bg-[rgb(var(--white-color))] {
                background-color: #ffff;
            }

            strong {
                font-weight: 600;
            }

            .rounded-2xl {
                border-radius: 1rem;
            }

            .text-center {
                text-align: center;
            }
            .text-right {
                text-align: right;
            }

            .block {
                display: block;
            }

            .text-base-30 {
                color: #dcdfea;
            }

            .[rgb(var(--base-color-80))] {
                color: #4a5578;
            }

            .text-base-90 {
                color: #30374f;
            }

            hr {
                border: 0;
                border-top: 1px solid #dcdfea;
            }

            .text-6xl {
                font-size: clamp(1.75rem, 0.7896rem+ 2.0033vw, 2.5rem);
                line-height: 1.4;
            }

            .text-2xl {
                font-size: clamp(
                    1.25rem,
                    calc(1.25rem+ ((1vw - 7.68px) * 0.1736)),
                    1.375rem
                );
                line-height: 1.2;
            }

            .text-lg {
                font-size: 1.125rem;
                line-height: 1.6;
            }

            .text-xl {
                font-size: 1.25rem;
                line-height: 1.6;
            }
            .mr-3 {
                margin-right: 0.75rem;
            }

            .space-y-4 > :not([hidden]) ~ :not([hidden]) {
                margin-top: 1rem;
            }

            .space-y-6 > :not([hidden]) ~ :not([hidden]) {
                margin-top: 1.5rem;
            }
            .space-x-6 > :not([hidden]) ~ :not([hidden]) {
                margin-left: 1.5rem;
            }
            .flex {
                display: flex;
            }

            .text-alert-green {
                color: #12b76a;
            }

            .rounded-lg {
                border-radius: 0.5rem;
            }

            .leading-\[1\.5\] {
                line-height: 1.5;
            }

            .text-[rgb(var(--primary-color-100))] {
                color: #2a85ff;
            }

            .py-2\.5 {
                padding-top: 0.625rem;
                padding-bottom: 0.625rem;
            }

            .font-medium {
                font-weight: 500;
            }

            .transition-all {
                transition-property: all;
                transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
                transition-duration: 150ms;
            }

            .list-leave-active {
                position: absolute;
            }

            .bg-gradient-custom {
                background: linear-gradient(
                        rgba(0, 0, 0, 0),
                        rgba(42, 133, 255, 1)
                    ),
                    linear-gradient(
                        rgba(42, 133, 255, 1),
                        rgba(42, 133, 255, 1)
                    );
            }

            .bg-gradient-custom:hover {
                background: linear-gradient(
                        rgba(0, 0, 0, 0.2),
                        rgba(42, 133, 255, 1)
                    ),
                    linear-gradient(
                        rgba(42, 133, 255, 1),
                        rgba(42, 133, 255, 1)
                    );
            }

            .border-0 {
                border-width: 0px;
            }

            .text-[rgb(var(--white-color))] {
                color: #ffff;
            }
            .w-2\/4 {
                width: 50%;
            }
            .max-h-\[150px\] {
                max-height: 150px;
            }
            .overflow-hidden {
                overflow: hidden;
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
                        <header class="mt-10 mb-6 max-w-[526px] mx-auto max-h-[150px] overflow-hidden">
                            <h1 class="text-center">
                                <a
                                    href=""
                                    target="_blank"
                                    rel="noopener noreferrer nofollow"
                                    class="inline-block"
                                >
                                    @if ($email_header_footer_setting['header_image'] != null)
                                        <img
                                            width="526"
                                            height="150"
                                            class=""
                                            src="{{ $email_header_footer_setting['header_image'] }}"
                                            alt="Tripcart logo"
                                        />
                                    @else
                                        <img
                                            width="526"
                                            height="150"
                                            class=""
                                            src="https://travel-saas.codewingsaas.com/images/TravelSassLogoPng.png"
                                            alt="Tripcart logo"
                                        />
                                    @endif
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
                                        font-size: 12px;
                                    "
                                >
                                    <p
                                        class="text-center max-w-[470px] mx-auto"
                                    >
                                        {!! $email_header_footer_setting['footer_note'] !!}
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
