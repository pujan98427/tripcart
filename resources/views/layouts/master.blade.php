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

        @livewire("show-master")
        @livewireStyles
        @vite("resources/scss/app.scss")
        @vite("resources/scss/frontend.scss")
        @stack("styles")
        @livewire("custom-css")
        @if($customHeaders && $customHeaders->custom_scripts_header)
            @livewire('custom-script-header', ['customScriptHeader' => json_decode($customHeaders->custom_scripts_header)])
        @endif
        @if($customHeaders && $customHeaders->google_scripts)
            <script>
                {!! json_decode($customHeaders->google_scripts) !!}
            </script>
        @endif
    </head>
    <body class="antialiased {{$class??""}}" >

        @if($customHeaders && $customHeaders->custom_scripts_body)
            @livewire('custom-script-body', ['customScriptBody' => json_decode($customHeaders->custom_scripts_body)])
        @endif

        <div class=" min-h-full  relative ">
            @livewire("notice-bar")
            <div id="main ">
            @yield('content')
        </div>
        @livewire("scroll-to-top")
        @if(isCurrencySwitcherEnabled() && !str_contains($class ?? '', 'trip-detail-page'))
            @livewire("currency-switcher", ['isSticky' => true])
        @endif
        @livewire("cookie-consent")
        @if(googleTranslateEnabled() && !\Agent::isMobile())
            @livewire("google-translate", ['source' => 'main'])
        @endif
        <footer class="footer m-[var(--section-spacing)]">
            @livewire("top-footer")
            @livewire("mid-footer")
            @livewire("footer")
        </footer>
        @livewireScripts
        @stack("scripts")
        @vite("resources/js/instant.js")

        @if($customHeaders && $customHeaders->custom_scripts_footer)
        @livewire('custom-script-footer', ['customScriptFooter' => json_decode($customHeaders->custom_scripts_footer)])
    @endif

    </body>
</html>
