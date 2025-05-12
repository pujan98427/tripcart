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
            .max-w-\[150px\] {
                max-width: 150px;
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
                font-size: 16px !important;
                color: #111322 !important;
            }

            .text-center {
                text-align: center;
            }

            .py-8 {
                padding-top: 32px;
                padding-bottom: 32px;
            }

            .px-8 {
                padding-left: 32px;
                padding-right: 32px;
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
                border-radius: 8px;
            }

            .mt-4 {
                margin-top: 16px;
            }

            .space-y-4 > :not([hidden]) ~ :not([hidden]) {
                margin-top: 16px;
                margin-bottom: 0;
            }
            .space-y-2 > :not([hidden]) ~ :not([hidden]) {
                margin-top: 8px;
                margin-bottom: 0;
            }
         

            .text-primary-100 {
                color: rgba(42, 133, 255, 1);
            }

            .max-w-\[470px\] {
                max-width: 470px;
            }

            .text-tc_xxs {
                font-size: 12px;
                line-height: 1.5;
            }

            .text-tc_xs {
                font-size: 14px;
                line-height: 1.42;
            }
            .text-tc_lg {
                font-size: 20px;
            }

            .mt-10 {
                margin-top: 10px;
            }

            .mt-4 {
                margin-top: 16px;
            }

            .mb-0 {
                margin-bottom: 0px;
            }
            .text-base{
                font-size:16px;
            }
            .text-xl{
                font-size: 20px;
            }

            .text-base-100 {
                color: #111322 !important;
            }
            .text-base-70 {
                color: #4A5578 !important;
            }
            .text-sm {
                font-size: 14px;
            }

            .p-8 {
                padding: 32px;
            }
            .text-base-80 {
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
                padding-left: 16px;
                padding-right: 16px;
            }

            .p-8 {
                padding: 32px;
            }

            .px-6 {
                padding-left: 24px;
                padding-right: 24px;
            }

            .py-8 {
                padding-top: 32px;
                padding-bottom: 32px;
            }

            .p-4 {
                padding: 16px;
            }
            .p-6 {
                padding: 24px;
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
                margin-top: 24px;
            }

            .mb-8 {
                margin-bottom: 32px;
            }
            .mt-8 {
                margin-top: 32px;
            }

            .mt-4 {
                margin-top: 16px;
            }

            .mt-5 {
                margin-top: 1.25em;
            }
            .my-6 {
                margin-top: 24px;
                margin-bottom: 24px;
            }

            .mb-6 {
                margin-bottom: 24px;
            }

            .my-0 {
                margin-top: 0px;
                margin-bottom: 0px;
            }

            .my-8 {
                margin-top: 32px;
                margin-bottom: 32px;
            }

            .mt-1 {
                margin-top: 4px;
            }

            .mt-2 {
                margin-top: 8px;
            }

            .mt-3 {
                margin-top: 12px;
            }

            .bg-[rgb(var(--white-color))] {
                background-color: #ffff;
            }

            strong {
                font-weight: 600;
            }

            .rounded-2xl {
                border-radius: 16px;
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

            .text-base-90 {
                color: #30374f;
            }

            hr {
                border: 0;
                border-top: 1px solid #dcdfea;
            }

            .text-6xl {
                font-size: clamp(2.222em, 3vw + 1em, 2.667em);
                line-height: 1.4;
            }

            .text-tc_xl {
                font-size: clamp(1.12em, 1vw + 0.75em,  1.223em);
            }

            .text-tc_lg {
                font-size: clamp(1em, 2vw + 0.5em, 1.111em);
            }
            .mr-3 {
                margin-right: 12px;
            }


            .space-y-6 > :not([hidden]) ~ :not([hidden]) {
                margin-top: 24px;
            }
            .space-x-6 > :not([hidden]) ~ :not([hidden]) {
                margin-left: 24px;
            }
            .flex {
                display: flex;
            }

            .text-alert-green {
                color: #12b76a;
            }

            .rounded-lg {
                border-radius: 8px;
            }

            .leading-\[1\.5\] {
                line-height: 1.5;
            }

            .text-[rgb(var(--primary-color-100))] {
                color: #2a85ff;
            }
            .mt-1{
                margin-top:4px;
            }

            .py-2\.5 {
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .font-medium {
                font-weight: 500;
            }
            .  .border-b {
                border-bottom-width: 1px;
            }
            .border-t {
                border-top-width: 1px;
            }

            .font-semibold {
                font-weight: 600;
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
                                    href="https://app.tripcart.com"
                                    target="_blank"
                                    rel="noopener noreferrer nofollow"
                                    class="inline-block"
                                >
                                        <img
                                            class="max-w-[150px] mx-auto"
                                            src="https://tripcart.com/wp-content/uploads/2024/08/final-logo.png"
                                            alt="Tripcart logo"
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
                                                class="p-8 text-base bg-white border-base-30 rounded-lg space-y-4"
                                            >
                                                <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
                                                    <!-- Body content -->
                                                    <tr>
                                                        <td class="content-cell">
                                                            <div class=" bg-white border-base-30 ">
                                                                <p>
                                                                    <em>*Great news, your test email was sent successfully!</em>
                                                                </p>
                                                                <div class="mt-4">
                                                                    Thank you for choosing Tripcart as your trusted partner in creating exceptional travel booking experiences.
                                                                </div>
                                                                <div class="mt-4">
                                                                    We're committed to ensuring everything runs smoothly so you can focus on what matters most - providing unforgettable journeys for your clients.
                                                                </div>
                                                                <div class="mt-8">
                                                                    Best regards,

                                                                    <p class="mt-1 mb-0">Raushan Jaiswal</p>
                                                                    <p class='mt-1 mb-0'>Founder & CEO, Tripcart</p>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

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
                            <tr>
                                <td
                                    class="default-header-color body mb-8"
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
                                        This is an automated email from Tripcart. Please do not reply to this emails.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
