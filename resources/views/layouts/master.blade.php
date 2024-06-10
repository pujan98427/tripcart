<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        @yield("meta")
        <title>@yield("title") | {{ config("app.name") }}</title>

        @livewireStyles
        @vite("resources/scss/app.scss")
        @vite("resources/scss/frontend.scss")
        @livewire("custom_script_header")
        @livewire("show-master")
        @livewire("custom-css")
    </head>
    <body class="antialiased {{$class??""}}" >
        @livewire("custom_script_body")
        <div class=" min-h-full  relative ">
            <div id="main ">
            @yield('content')
        </div>
        @livewire("scroll-to-top")
        @livewire("footer")
        @livewireScripts
        @stack("scripts")
        @livewire("custom_script_footer")
    </body>
</html>
