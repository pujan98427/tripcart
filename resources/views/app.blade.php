<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Primary Meta Tags -->
    <title>Tripcart: Travel & Tour Booking Platform</title>
    <meta name="title" content="Tripcart: Travel & Tour Booking Platform" />
    <meta name="description" content="Tripcart is the best travel booking platform used by many travel agencies and tour operators. Amazing features and SEO-friendly." />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://app.tripcart.com/" />
    <meta property="og:title" content="Tripcart: Travel & Tour Booking Platform" />
    <meta property="og:description" content="Tripcart is the best travel booking platform used by many travel agencies and tour operators. Amazing features and SEO-friendly." />
    <meta property="og:image" content="{{ asset('images/tripcart_meta.png') }}" />

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image" />
    <meta property="twitter:url" content="https://app.tripcart.com/" />
    <meta property="twitter:title" content="Tripcart: Travel & Tour Booking Platform" />
    <meta property="twitter:description" content="Tripcart is the best travel booking platform used by many travel agencies and tour operators. Amazing features and SEO-friendly." />
    <meta property="twitter:image" content="{{ asset('images/imageLoading.webp') }}" />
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
</head>

<body class="antialiased trip-cart-backend">
<div id="app"></div>

@vite('resources/js/app.js')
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
        <script type="text/javascript">window.$crisp=[];window.CRISP_WEBSITE_ID="c27d2d31-2d92-4cb8-b918-8a6011d46904";(function(){d=document;s=d.createElement("script");s.src="https://client.crisp.chat/l.js";s.async=1;d.getElementsByTagName("head")[0].appendChild(s);})();</script>
    @endif
</html>
