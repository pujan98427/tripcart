<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>{{ config("app.name") }}</title>
        @vite("resources/scss/app.scss")
        @vite("resources/scss/frontend.scss")
        <style>
              body{
                --text-base: 18px;
              }  
        </style>
        <script src="{{ asset("js/axios.min.js") }}"></script>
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
                        <h1 class="inline-flex text-tc_4xl max-w-[112px]">
                            <a href="props.location" class="inline-block">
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

                    <h2 class="text-tc_4xl font-medium">Log In</h2>
                    <form id="loginForm" method="POST">
                        @csrf
                        <div class="space-y-6 mt-4">
                            <div class="mb-4 pw-hide relative">
                                <input
                                    class="openInput focus:border-secondary-100 py-2.5 px-4  rounded shadow-1 h-11 border border-base-30 w-full text-tc_xs  text-base-100 placeholder-base-50"
                                    type="email"
                                    name="email"
                                    placeholder="Email Address"
                                    id="email"
                                    required
                                />
                                @error("email")
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                            <div class="mb-4 pw-hide relative">
                                <input
                                    class="py-2.5 px-4 rounded shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    name="password"
                                    placeholder="Password"
                                    type="password"
                                    id="password"
                                    required
                                />
                                @error("password")
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                            <p class="text-tc_xs mt-2">
                                <a
                                    href="{{ route("client.forgot.password") }}"
                                    class="underline underline-offset-4  text-base-60 hover:text-secondary-100 font-medium hover:underline"
                                >
                                    Forgot your password?
                                </a>
                            </p>
                            <button
                                type="submit"
                                class="py-[11px] text-white text-tc_xs rounded border inline-flex items-center gap-2.5 justify-center w-full px-4 border-secondary-100 bg-secondary-100 hover:border-secondary-100 hover:bg-white hover:text-secondary-100"
                            >
                                Log In
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
    <script>
        document
            .getElementById('loginForm')
            .addEventListener('submit', async function (event) {
                event.preventDefault();
                const form = event.target;
                const formData = new FormData(form);
    
                // Clear previous error messages
                document
                    .querySelectorAll('.error-message')
                    .forEach((el) => el.remove());
    
                try {
                    const response = await axios.patch(
                        '{{ route("client.login") }}',
                        Object.fromEntries(formData.entries()),
                        {
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                            },
                            maxRedirects: 0, // Prevent Axios from following redirects
                        },
                    );
    
                    // Redirect to the dashboard or another page if login is successful
                    if (response?.data?.url) {
                        window.location.href = response.data.url;
                    } else {
                        displayErrorMessage(response.data.message);
                    }
                } catch (error) {
                    const errors = error?.response?.data?.errors;
                    if (errors) {
                        Object.keys(errors).forEach((key) => {
                            const input = form.querySelector(`[name="${key}"]`);
                            if (input) {
                                const errorElement =
                                    document.createElement('small');
                                errorElement.classList.add(
                                    'error-message',
                                    'text-red-500',
                                    'block',
                                    'mt-1',
                                );
                                errorElement.textContent =
                                    errors[key].join(', ');
                                input
                                    .closest('.pw-hide')
                                    .appendChild(errorElement);
                            }
                        });
                    } else {
                        // Handle generic error message
                        displayErrorMessage(
                            error?.response?.data?.message ||
                                'An error occurred. Please try again.'
                        );
                    }
                }
            });
    
        function displayErrorMessage(message) {
            const submitButton = document.querySelector('button[type="submit"]');
            if (!submitButton) return;
    
            // Remove existing error messages near the submit button
            const existingError = submitButton.nextElementSibling;
            if (existingError && existingError.classList.contains('error-message')) {
                existingError.remove();
            }
    
            // Create new error message element
            const errorContainer = document.createElement('div');
            errorContainer.classList.add(
                'error-message',
                'text-red-500',
                'text-center',
                'mt-2'
            );
            errorContainer.textContent = message;
    
            // Insert error message after the submit button
            submitButton.after(errorContainer);
        }
    </script>    
</html>
