<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>
    @vite('resources/scss/app.scss')
</head>

<body>
    <div class="min-h-full h-auto flex flex-col items-center justify-center">
        @yield('content')
    </div>
</body>

</html>
