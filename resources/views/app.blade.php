<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Primary Meta Tags -->
    <title>Tripcart - The Easiest Way to Build Tour Booking Websites</title>
    <meta name="title" content="Tripcart: Travel & Tour Booking Platform" />
    <meta name="description" content="Create tour booking websites, manage bookings and receive payments from customers worldwide. 30 days trial. No Credit card required." />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://app.tripcart.com/" />
    <meta property="og:title" content="Tripcart - The Easiest Way to Build Tour Booking Websites" />
    <meta property="og:description" content="Create tour booking websites, manage bookings and receive payments from customers worldwide. 30 days trial. No Credit card required." />
    <meta property="og:image" content="{{ asset('images/tripcart_meta.png') }}" />

    <!-- Twitter -->
    <meta property="twitter:card" content="website" />
    <meta property="twitter:url" content="https://app.tripcart.com/" />
    <meta property="twitter:title" content="Tripcart - The Easiest Way to Build Tour Booking Websites" />
    <meta property="twitter:description" content="Create tour booking websites, manage bookings and receive payments from customers worldwide. 30 days trial. No Credit card required." />
    <meta property="twitter:image" content="{{ asset('images/tripcart_meta.png') }}" />
    <meta property="og:image:width" content="1080">
    <meta property="og:image:height" content="904">
    <!-- Favicon and Apple Touch Icon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon"/>
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon"/>
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.ico') }}" />
    <link rel="apple-touch-startup-image" href="{{ asset('images/favicon.ico') }}" />
    <meta rel="apple-touch-icon-precomposed" content="{{ asset('images/favicon.ico') }}" />
    <meta name="msapplication-logo" content="{{ asset('images/favicon.ico') }}" />
    <meta property="msapplication-logo" content="{{ asset('images/favicon.ico') }}" />
    <meta name="msapplication-TileImage" content="{{ asset('images/favicon.ico') }}" />
    <meta property="msapplication-TileImage" content="{{ asset('images/favicon.ico') }}" />

    <title>{{ config('app.name') }}</title>
    @vite('resources/scss/app.scss')
    @vite('resources/scss/backend.scss')
    {{-- Goole Tag Manager --}}
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', "{{ config('travel-sass.gtm.id') }}");
    </script>
    {{-- End Google Tag Manager --}}
</head>

<body class="antialiased trip-cart-backend">
<div id="app"></div>

@vite('resources/js/app.js')
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('travel-sass.gtm.id') }}" height="0"
    width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
@php
    \Debugbar::disable();
@endphp
</body>
    @if (config('app.env') === 'production')
        <script type="text/javascript">
            (function(c,l,a,r,i,t,y){
                c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
                t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
                y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
            })(window, document, "clarity", "script", "nbok3vpb87");
        </script>
        <script type="text/javascript" charset="utf-8">
            window.addEventListener('load', () => {
                const widgetElement = document.createElement('charla-widget');
                widgetElement.setAttribute("p", "d7a47269-24f8-4f64-a5bc-6e9e4de8b72b");
                document.body.appendChild(widgetElement);
                const widgetCode = document.createElement('script');
                widgetCode.src = 'https://app.getcharla.com/widget/widget.js';
                document.body.appendChild(widgetCode);
            })
        </script>
    @endif
</html>
