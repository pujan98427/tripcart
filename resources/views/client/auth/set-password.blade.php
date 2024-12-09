<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>{{ config("app.name") }}</title>
        @vite("resources/scss/app.scss")
        @vite("resources/scss/backend.scss")
    </head>

    <body class="antialiased">
        <div
            class="[background:linear-gradient(0deg,rgba(10,180,81,0.50)0%,_rgba(10,180,81,0.50)100%),#000]"
        >
            <div
                class="flex justify-center items-center h-screen overflow-auto"
            >
                <div
                    class="max-w-[610px] w-full bg-white py-10 px-6 md:px-10 rounded-lg my-10 mx-4"
                >
                    <div class="mb-4">
                        <h1 class="inline-flex text-tc_4xl">
                            <a class="inline-block">
                                <img
                                    width="246"
                                    height="56"
                                    class="mx-auto w-full"
                                    src="/images/tripCartLogoMain.svg"
                                    alt="Logo"
                                />
                            </a>
                        </h1>
                    </div>

                    <h2 class="text-5xl font-medium">
                        Welcome {{ explode(" ", $client->name)[0] }},
                    </h2>
                    <p class="text-lg mt-2 font-medium">
                        Let's create your Password
                    </p>

                    <form
                        action="{{ route("client.save.password", $client->remember_token) }}"
                        method="POST"
                    >
                        @csrf
                        <div class="space-y-6 mt-4">
                            <div class="mb-4 pw-hide relative">
                                <input
                                    readonly
                                    class="openInput focus:border-secondary-100 py-2.5 px-4 rounded-lg shadow-1 h-11 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    type="email"
                                    value="{{ $client->email }}"
                                    placeholder="Email Address"
                                />
                                @error("email")
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>

                            <div class="mb-4 pw-hide relative">
                                <input
                                    class="py-2.5 px-4 rounded-lg shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    name="password"
                                    placeholder="New Password"
                                    type="password"
                                    required
                                />
                                @error("password")
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>

                            <div class="mb-4 pw-hide relative">
                                <input
                                    class="py-2.5 px-4 rounded-lg shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    name="password_confirmation"
                                    placeholder="Confirm Password"
                                    type="password"
                                    required
                                />
                                @error("password_confirmation")
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="py-[11px] text-white text-sm rounded border inline-flex items-center gap-2.5 justify-center w-full px-4 border-secondary-100 bg-secondary-100 hover:border-secondary-100 hover:bg-white hover:text-secondary-100"
                            >
                                Change Password
                            </button>

                            <p
                                class="text-base-60 text-sm max-w-[360px] mx-auto font-medium text-center"
                            >
                                Don't have an account?
                                <a
                                    class="text-secondary-100"
                                    rel="noopener noreferrer"
                                    target="_blank"
                                >
                                    Sign up!
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
