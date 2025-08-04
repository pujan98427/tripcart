<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", agencyLanguage()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('meta')
    <title>
        @yield('title')
    </title>
    @if($customHeaders && $customHeaders->custom_scripts_header)
        {!! json_decode($customHeaders->custom_scripts_header) !!}
    @endif
    @if($customHeaders && $customHeaders->google_scripts)
        {!! json_decode($customHeaders->google_scripts) !!}
    @endif
    @livewire("show-master")
    @livewireStyles
    @vite(["resources/scss/app.scss","resources/scss/frontend.scss"])

     @push('delayed-scripts')
     loadScript("{{ Vite::asset('resources/js/carousel.js') }}?v={{ config('app.app_version') }}", "carousel");
     loadScript("{{ Vite::asset('resources/js/instant.js') }}?v={{ config('app.app_version') }}", "instant");
    @endpush
    @stack('styles')
    @livewire("custom-css")

</head>

<body class="antialiased trip-search  {{'trip_category-'. $title??''}}" id="{{'trip_category-'. $title??''}}">
    @if($customHeaders && $customHeaders->custom_scripts_body)
        {!! json_decode($customHeaders->custom_scripts_body) !!}
    @endif
    <div class=" min-h-full  relative ">
        <div id="main ">
            {{ $slot }}
        </div>
        @livewire("scroll-to-top")
        @if(googleTranslateEnabled() && !\Agent::isMobile())
            @livewire("google-translate", ['source' => 'main'])
        @endif
        @if(isCurrencySwitcherEnabled())
            @livewire("currency-switcher", ['isSticky' => true])
        @endif
        <footer class="footer m-[var(--section-spacing)]">
            @livewire("top-footer")
            @livewire("mid-footer")
            @livewire("footer")
        </footer>
    </div>
@livewireScripts
@stack('scripts')

<script>
    const loadedScripts = new Set();
    function loadScript(src, scriptName = '') {
        if (loadedScripts.has(src)) return;
        const s = document.createElement('script');
        s.src = src;
        s.type = 'module';
        s.onload = () => loadedScripts.add(src);
        document.head.appendChild(s);
    }
    const userInteractionEvents = ['scroll', 'click', 'touchstart','mouseenter'];
    const scriptHandler = () => {
        @stack('delayed-scripts')
        userInteractionEvents.forEach(e => window.removeEventListener(e, scriptHandler));
    };
    userInteractionEvents.forEach(e => window.addEventListener(e, scriptHandler, { once: true }));
</script>

@if($customHeaders && $customHeaders->custom_scripts_footer)
    {!! json_decode($customHeaders->custom_scripts_footer) !!}
@endif

</body>
</html>
