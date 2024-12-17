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
                    Welcome {{ $user->first_name ?? '' }},
                </h2>
                <p class="text-lg mt-2 font-medium">Let's create your Password</p>

                <form action="/reset-password" method="post">
                    <div class="space-y-6 mt-4">
                        @csrf
                        <input type="hidden" name="token" value="{{ request()->route('token') }}">
                        <input type="hidden" name="context" value="{{ request()->route('context') ?? '' }}">
                        <div class="mb-4 pw-hide relative">
                            <input readonly disabled
                                class="openInput focus:border-secondary-100 py-2.5 px-4 rounded-lg  shadow-1 h-11 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                type="email" name="email" value="{{ $reset->email }}" placeholder="Email Address" />
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-4 pw-hide relative">
                            <input
                                class="py-2.5 px-4 rounded-lg  shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                name="password" placeholder="New Password" type="password" />
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-4 pw-hide relative">
                            <input
                                class="py-2.5 px-4 rounded-lg  shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                name="password_confirmation" placeholder="Confirm Password" type="password" />
                            @error('password_confirmation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <Button
                            class="py-[11px] text-white text-sm rounded border inline-flex items-center gap-2.5 justify-center  w-full px-4   border-secondary-100 bg-secondary-100 hover:border-secondary-100 hover:bg-white hover:text-secondary-100">
                            Change Password
                        </Button>

                        <p class="text-base-60 text-sm max-w-[360px] mx-auto font-medium text-center">
                            By clicking either button, you agree to our
                            <a class="text-secondary-100" href="https://tripcart.com/terms-and-conditions"
                                rel="noopener noreferrer" target="_blank">Terms</a> and
                            <a class="text-secondary-100" href="https://tripcart.com/privacy-policy"
                                rel="noopener noreferrer" target="_blank">Privacy Policy</a>
                        </p>
                    </div>
            </div>
        </div>
    </div>

    {{-- <div class="md:flex justify-center items-center min-h-screen"> --}}

    {{--    <div class="max-w-[525px]"> --}}
    {{--        <h2 class="text-tc_2xl mb-6"> --}}
    {{--            Reset Password --}}
    {{--        </h2> --}}
    {{--        <form  action="/reset-password" method="post"> --}}
    {{--            @csrf --}}
    {{--            <input type="hidden" name="email"  value="{{ $reset->email }}"> --}}
    {{--            <input type="hidden" name="token"  value="{{ request()->route('token') }}"> --}}
    {{--            <div class=" mb-4"> --}}
    {{--                <label class="font-medium text-tc_xs mb-2 inline-block" for="">New Password</label> --}}
    {{--                <input  type="password" name="password" class="rounded-xl shadow-1 h-14 border-2 border-base-color-30 w-full text-tc_xs text-base-color-70 placeholder-base-color-70 py-2.5 px-4  " > --}}
    {{--            </div> --}}
    {{--            <div class=" mb-4"> --}}
    {{--                <label class="font-medium text-tc_xs mb-2 inline-block" for="">Confirm Password</label> --}}
    {{--                <input  type="password" name="password_confirmation" class="rounded-xl shadow-1 h-14 border-2 border-base-color-30 w-full text-tc_xs text-base-color-70 placeholder-base-color-70 py-2.5 px-4  " > --}}
    {{--            </div> --}}

    {{--            <div class=""> --}}
    {{--                <x-button type="submit" class="px-6 py-2.5" value="Submit">Reset Password</x-button> --}}
    {{--            </div> --}}
    {{--        </form> --}}
    {{--    </div> --}}

    {{-- </div> --}}
</body>

</html>
