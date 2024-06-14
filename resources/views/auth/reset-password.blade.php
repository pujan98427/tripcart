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

<body class="antialiased">
{{--@if (session('status'))--}}
{{--    <div class="mb-4 font-medium text-sm text-green-600">--}}
{{--        {{ session('status') }}--}}
{{--    </div>--}}
{{--@endif--}}


<div class="md:flex justify-center items-center min-h-screen">

        <div class="max-w-[525px]">
            <h2 class="text-3xl mb-6">
                Reset Password
            </h2>
            <form  action="/reset-password" method="post">
                @csrf
                <input type="hidden" name="email"  value="{{ $reset->email }}">
                <input type="hidden" name="token"  value="{{ request()->route('token') }}">
                <div class=" mb-4">
                    <label class="font-medium text-sm mb-2 inline-block" for="">New Password</label>
                    <input  type="password" name="password" class="rounded-xl shadow-1 h-14 border-2 border-base-color-30 w-full text-sm text-base-color-70 placeholder-base-color-70 py-2.5 px-4  " >
                </div>
                <div class=" mb-4">
                    <label class="font-medium text-sm mb-2 inline-block" for="">Confirm Password</label>
                    <input  type="password" name="password_confirmation" class="rounded-xl shadow-1 h-14 border-2 border-base-color-30 w-full text-sm text-base-color-70 placeholder-base-color-70 py-2.5 px-4  " >
                </div>

                <div class="">
                    <x-button type="submit" class="px-6 py-2.5" value="Submit">Reset Password</x-button>
                </div>
            </form>
        </div>

</div>
</body>

</html>
