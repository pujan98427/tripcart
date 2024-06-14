<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
</head>

<body class="antialiased">
@if (session('status'))
    <div class="mb-4 font-medium text-sm text-green-600">
        {{ session('status') }}
    </div>
@endif
<form action="/reset-password" method="post">
    @csrf
    <input type="email" name="email" readonly value="{{ $reset->email }}">
    <input type="password" name="password" >
    <input type="password" name="password_confirmation" >
    <input type="hidden" name="token"  value="{{ request()->route('token') }}">
    <input type="submit" value="Submit">
</form>
</body>

</html>
