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
    @php
        // Define all delayed scripts that should be loaded on user interaction
        $delayedScripts = [
            'carousel' => Vite::asset('resources/js/carousel.js'),
           
        ];
    @endphp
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
@php
// Define all delayed scripts that should be loaded on user interaction
$delayedScripts = [
    'instant' => Vite::asset('resources/js/instant.js'),
];
@endphp
<script>
  // Track loaded scripts to prevent duplicate loading
  const loadedScripts = new Set();
  
  function loadScript(src, scriptName = '') {
    if (loadedScripts.has(src)) {
      console.log(`Script ${scriptName} already loaded:`, src);
      return;
    }
    
    const s = document.createElement('script');
    s.src = src;
    s.type = 'module'; // Important for Vite builds
    s.onload = () => {
      console.log(`Script ${scriptName} loaded successfully:`, src);
      loadedScripts.add(src);
    };
    s.onerror = () => {
      console.error(`Failed to load script ${scriptName}:`, src);
    };
    document.head.appendChild(s);
  }

  // Load all delayed scripts on user interaction
  const userInteractionEvents = ['scroll', 'click', 'touchstart'];
  const scriptHandler = () => {
    // Load all delayed scripts
    @foreach($delayedScripts as $name => $script)
    loadScript("{{ $script }}", "{{ $name }}");
    @endforeach
    
    // Remove all event listeners after loading
    userInteractionEvents.forEach(e => window.removeEventListener(e, scriptHandler));
  };

  userInteractionEvents.forEach(e => window.addEventListener(e, scriptHandler, { once: true }));
</script>

@if($customHeaders && $customHeaders->custom_scripts_footer)
    {!! json_decode($customHeaders->custom_scripts_footer) !!}
@endif

</body>
</html>
