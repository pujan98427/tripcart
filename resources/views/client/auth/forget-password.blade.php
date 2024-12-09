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

                    <h2 class="text-tc_4xl font-medium">Reset your Password</h2>
                    <form id="forgetPassword">
                        <div class="space-y-6 mt-4">
                            <div class="mb-4 pw-hide relative">
                                <input
                                    name="email"
                                    class="openInput focus:border-secondary-100 py-2.5 px-4 rounded shadow-1 h-11 border border-base-30 w-full text-tc_xs text-base-100 placeholder-base-50"
                                    type="email"
                                    placeholder="Email Address"
                                    required
                                />
                            </div>

                            <button
                                type="submit"
                                class="py-[11px] text-white text-tc_xs rounded border inline-flex items-center gap-2.5 justify-center w-full px-4 border-secondary-100 bg-secondary-100 hover:border-secondary-100 hover:bg-white hover:text-secondary-100"
                            >
                                Reset My Password
                            </button>
                            <p
                                class="text-base-60 text-tc_xs max-w-[360px] mx-auto font-medium text-center"
                            >
                                Return to
                                <a
                                    href="{{ route("client.account") }}"
                                    class="text-secondary-100 underline underline-offset-4     hover:underline"
                                    rel="noopener noreferrer"
                                >
                                    Log In
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
    <script>
        document
            .getElementById('forgetPassword')
            .addEventListener('submit', async function (event) {
                event.preventDefault();
                const form = event.target;
                const formData = new FormData(form);
                const submitButton = form.querySelector(
                    'button[type="submit"]',
                );

                // Clear previous error messages and success messages
                document
                    .querySelectorAll('.error-message, .success-message')
                    .forEach((el) => el.remove());

                // Show loading spinner and disable the button
                showLoading(submitButton);

                try {
                    const response = await axios.patch(
                        '{{ route("client.forgot.password.link") }}',
                        Object.fromEntries(formData.entries()),
                        {
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                            },
                        },
                    );
                    if (response.data.status == 'success') {
                        // Display success message below the submit button
                        displaySuccessMessage(response.data.message);

                        // Reset the form input field
                        form.reset();
                    } else {
                        displayErrorMessage(response.data.message);
                    }
                } catch (error) {
                    const errors = error?.response?.data?.errors;
                    if (errors) {
                        // Since there's only one input (email), show errors for email
                        const emailInput = form.querySelector('[name="email"]');
                        if (emailInput) {
                            const errorElement =
                                document.createElement('small');
                            errorElement.classList.add(
                                'error-message',
                                'text-red-500',
                                'block',
                                'mt-1',
                            );
                            errorElement.textContent =
                                errors.email?.join(', ') || 'An error occurred';
                            emailInput
                                .closest('.pw-hide')
                                .appendChild(errorElement);
                        }
                    }
                } finally {
                    // Remove loading spinner and restore button text
                    hideLoading(submitButton);
                }
            });

        function displayErrorMessage(message) {
            const form = document.getElementById('forgetPassword');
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

        function displaySuccessMessage(message) {
            const form = document.getElementById('forgetPassword');
            const successContainer = document.createElement('div');
            successContainer.classList.add(
                'success-message',
                'text-green-500',
                'text-center',
                'mt-4', // margin-top to give space from submit button
            );
            successContainer.textContent = message;

            // Append success message below the submit button
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.insertAdjacentElement('afterend', successContainer);
        }

        function showLoading(button) {
            // Change button text to loading and add a spinner
            button.disabled = true;
            const loadingSpinner = document.createElement('span');
            loadingSpinner.classList.add(
                'spinner',
                'border-2',
                'border-t-transparent',
                'border-white',
                'animate-spin',
                'w-4',
                'h-4',
                'inline-block',
            );
            button.innerHTML = ''; // Clear the button text
            button.appendChild(loadingSpinner);
        }

        function hideLoading(button) {
            // Restore original button text and remove the spinner
            button.disabled = false;
            button.innerHTML = 'Reset My Password'; // Restore the original button text
        }
    </script>
</html>
