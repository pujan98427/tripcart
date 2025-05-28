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
        .font-semibold{ font-weight: 600; }
        .mt-8 {
            margin-top: 2rem;
        }
        .mt-10 {
            margin-top: 2.5rem ;
        }
        .mt-4 {
            margin-top: 1rem ;
        }
        .text-tc_xs {
            font-size: 0.875rem ;
            line-height: 1.42;
        }
        .p-8 {
            padding: 2rem;-
        }
        .text-base {
            font-size: 16px;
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
    </style>
</head>
<body>
<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
        <td align="center">
            <table class="content" style="padding: 8px" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                <header class="mt-10 mb-6 max-w-[526px] mx-auto overflow-hidden">
                    <h1 class="text-center">
                        <a href="{{ isset($redirectionLink) && $redirectionLink ? $redirectionLink : config('app.url', "") }}" target="_blank" rel="noopener noreferrer nofollow" aria-label="brand-logo" class="inline-block">
                            @if(isset($image) && $image)
                                <img class="" src="{{ $image }}" alt="{{ isset($headerText) && $headerText ? $headerText : 'Site logo' }}" />
                            @elseif(isset($headerText) && $headerText)
                            <span class="text-tc_xl text-[rgb(var(--base-color-80))] font-medium" style="font-size: 1.25em">{{ $headerText }}</span>
                            @else
                                <img class="" src="https://tripcart.com/wp-content/uploads/2024/08/final-logo.png" alt="Site logo" />
                            @endif
                        </a>
                    </h1>
                </header>
                <!-- Email Body -->
                <tr>
                    <td class="body text-base" width="100%" cellpadding="0" cellspacing="0" style="border: hidden !important">
                        @yield('body')
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <!-- Email Footer -->
    @php($hasCustomFooter = $hasCustomFooter ?? false)
    @if(!$hasCustomFooter)
        <tr>
            <td class="body" width="100%" cellpadding="0" cellspacing="0" style="border: hidden !important">
                <table class="footer" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                        <td class="content-cell" align="center" style="margin-top: 16px">
                            <p style="margin-top: 16px; color: #3e3e3e">
                                This is an automated email from
                                {{ $agencyName ?? config("app.name", "Tripcart") }}. Please do not
                                reply to this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    @endif

</table>
</body>
</html>
