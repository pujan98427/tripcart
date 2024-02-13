<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title') |
        {{ config('app.name') }}
    </title>

    @livewireStyles
    @vite('resources/scss/app.scss')
    @stack('styles')

</head>

<body class="antialiased ">
<div class=" min-h-full  relative pb-[var(--footer-height,80px)]">
    <div id="main ">
        {{ $slot }}
    </div>

    @livewireScripts
</div>
@stack('scripts')

</body>
</html>
