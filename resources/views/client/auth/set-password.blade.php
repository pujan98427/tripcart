<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>{{ config("app.name") }}</title>
        @vite("resources/scss/app.scss")
        @vite("resources/scss/backend.scss")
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
                        <h1 class="inline-flex text-tc_4xl">
                            <a class="inline-block">
                                <img
                                    width="246"
                                    height="56"
                                    class="mx-auto w-full"
                                    src="{{ asset("images/tripCartLogoMain.svg") }}"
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

                    <form id="createPassword">
                        <div class="space-y-6 mt-4">
                            <div class="mb-4 pw-hide relative">
                                <input
                                    readonly
                                    class="openInput focus:border-secondary-100 py-2.5 px-4 rounded-lg shadow-1 h-11 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    type="email"
                                    value="{{ $client->email }}"
                                    placeholder="Email Address"
                                />
                            </div>

                            <div class="mb-4 pw-hide relative">
                                <input
                                    class="py-2.5 px-4 rounded-lg shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    name="password"
                                    placeholder="New Password"
                                    type="password"
                                    required
                                />
                            </div>

                            <div class="mb-4 pw-hide relative">
                                <input
                                    class="py-2.5 px-4 rounded-lg shadow-1 h-11 openInput focus:border-secondary-100 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    name="password_confirmation"
                                    placeholder="Confirm Password"
                                    type="password"
                                    required
                                />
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

        <script>
            document
                .getElementById('createPassword')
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
                            '{{ route("client.save.password", $client->remember_token) }}',
                            Object.fromEntries(formData.entries()),
                            {
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document
                                        .querySelector(
                                            'meta[name="csrf-token"]',
                                        )
                                        .getAttribute('content'),
                                },
                            },
                        );

                        // Redirect if account URL exists
                        if (response?.data?.account) {
                            window.location.href = response.data.account;
                        } else {
                            // Display error if account URL is missing
                            displayErrorMessage(
                                'An unexpected error occurred. Please try again.',
                            );
                        }
                    } catch (error) {
                        const errors = error?.response?.data?.errors;
                        if (errors) {
                            Object.keys(errors).forEach((key) => {
                                const input = form.querySelector(
                                    `[name="${key}"]`,
                                );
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
                            // General fallback error message
                            displayErrorMessage(
                                'An unexpected error occurred. Please try again.',
                            );
                        }
                    }
                });

            function displayErrorMessage(message) {
                const form = document.getElementById('createPassword');
                const errorContainer = document.createElement('div');
                errorContainer.classList.add(
                    'error-message',
                    'text-red-500',
                    'text-center',
                    'mb-4',
                );
                errorContainer.textContent = message;

                // Append error message to the form
                form.prepend(errorContainer);
            }
        </script>
    </body>
</html>
