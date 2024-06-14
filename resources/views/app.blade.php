<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
<?php
$permissionsArray = [];
if(auth()->check()){
    $permissionsJson = auth()->check() ? auth()->user()->jsPermissions() : 0;
    $permissionsArray = json_decode($permissionsJson);
    $permissionsArray->permissions[] = auth()->user()->getUserType();
}
?>
<script type="text/javascript">
    window.Laravel = {
        csrfToken: "{{ csrf_token() }}",
        jsPermissions: {!! json_encode($permissionsArray) !!},
    }
</script>
</body>

</html>
