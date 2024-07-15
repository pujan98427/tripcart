<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        @yield("meta")
        <title>@yield("title") | {{ config("app.name") }}</title>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        @if($customHeaders && $customHeaders->custom_scripts_header)
            <script>{!! json_decode($customHeaders->custom_scripts_header) !!}</script>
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
            <script>{!! json_decode($customHeaders->custom_scripts_body) !!}</script>
        @endif
        <div class=" min-h-full  relative ">
            <div id="main ">
            @yield('content')
        </div>
        @livewire("scroll-to-top")
        <footer class="footer m-[var(--section-spacing)]">
            @livewire("top-footer")
            @livewire("mid-footer")
            @livewire("footer")
        </footer>
        @livewireScripts
        @stack("scripts")
        @if($customHeaders && $customHeaders->custom_scripts_footer)
            <script>{!! json_decode($customHeaders->custom_scripts_footer) !!}</script>
        @endif
    </body>
</html>
