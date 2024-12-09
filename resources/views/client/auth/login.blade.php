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
    <div class="  [background:linear-gradient(0deg,rgba(10,180,81,0.50)0%,_rgba(10,180,81,0.50)100%),#000]">
        <div class="flex justify-center items-center h-screen overflow-auto">
            <div class=" max-w-[610px] w-full bg-white py-10 px-6  md:px-10 rounded-lg my-10 mx-4">
                <div class="mb-4 ">
                    <h1 class="inline-flex text-tc_4xl">
                        <a href="props.location" class="inline-block">
                            <img width="246" height="56" class="mx-auto w-full" src="/images/tripCartLogoMain.svg"
                                alt="Logo" />
                        </a>
                    </h1>
                </div>

                <h2 class="text-5xl font-medium">
                    Log In
                </h2>
                <form action="/reset-password" method="post">
                    <div class="space-y-6 mt-4">
                        @csrf
                        <input type="hidden" name="token" value="{{ request()->route('token') }}">
                        <div class="mb-4 pw-hide relative">
                            <input class="openInput focus:border-secondary-100 py-2.5 px-4 rounded-lg  shadow-1 h-11 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                type="email" name="email" placeholder="Email Address" />
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-4 pw-hide relative">
                            <input
                                class="py-2.5 px-4 rounded-lg  shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                name="password" placeholder="Password" type="password" />
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <p class="text-sm mt-2">
                            <a class="underline-offset-4 text-base-60  hover:text-secondary-100 font-medium hover:underline">
                                Forgot your password?
                            </a>
                        </p>
                        <Button
                            class="py-[11px] text-white text-sm rounded border inline-flex items-center gap-2.5 justify-center  w-full px-4   border-secondary-100 bg-secondary-100 hover:border-secondary-100 hover:bg-white hover:text-secondary-100">
                            Log In
                        </Button>

                        <p class="text-base-60 text-sm max-w-[360px] mx-auto font-medium text-center">
                            Don't have an account?
                            <a class="text-secondary-100" href="" rel="noopener noreferrer" target="_blank">Sign up!</a>
                        </p>
                    </div>
            </div>
        </div>
    </div>
</body>

</html>
