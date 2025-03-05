<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", agencyLanguage()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        @yield("meta")
        <title>@yield("title")</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        @if($customHeaders && $customHeaders->custom_scripts_header)
            {!! json_decode($customHeaders->custom_scripts_header) !!}
        @endif
        @livewire("show-master")
        @livewireStyles
        @vite("resources/scss/app.scss")
        @vite("resources/scss/frontend.scss")        
        @stack("styles")
        @livewire("custom-css")
    </head>
    <body class="antialiased {{$class??""}}" >
        @if($customHeaders && $customHeaders->custom_scripts_body)
            {!! json_decode($customHeaders->custom_scripts_body) !!}
        @endif
        <div class=" min-h-full  relative ">
            @livewire("notice-bar")
            <div id="main ">
            @yield('content')
        </div>
        @livewire("scroll-to-top")
        @if(!isset($page) || $page !== "trip-detail")
            @livewire("currency-switcher")
        @endif
        @livewire("cookie-consent")
        <footer class="footer m-[var(--section-spacing)]">
            @livewire("top-footer")
            @livewire("mid-footer")
            @livewire("footer")
        </footer>
        @livewireScripts
        @stack("scripts")
        @if($customHeaders && $customHeaders->custom_scripts_footer)
            {!! json_decode($customHeaders->custom_scripts_footer) !!}
        @endif
    </body>
</html>
