@extends("layouts.master", ["class" => "pages"])
@section("content")
    {{--
        <div class="shadow-11">
        @livewire("header", ["navigations" => $navigations])
        </div>
    --}}
    <div class="mx-4 my-20">
        <div class="max-w-[530px] w-full px-6 rounded-lg mx-auto">
            <h2 class="text-tc_2xl text-center">Reset your Password</h2>
            <form class="mt-8" id="forgetPassword">
                <div class="space-y-6 mt-4">
                    <div class="relative">
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-30))] rounded-lg px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            type="email"
                            name="email"
                            placeholder="Email Address"
                            required
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            Email Address
                        </label>
                        <p class="text-red-500 mt-1.5 text-tc_sm">email Error msg here</p>
                    </div>

                    <x-button type="submit" class="py-2.5 w-full px-4">
                        Reset My Password
                    </x-button>
                    <p class="text-tc_xs text-center">
                        <a
                            href="{{ route("client.account") }}"
                            class="underline underline-offset-4 text-[rgb(var(--primary-color-100))] font-medium hover:underline"
                        >
                            Back to login
                        </a>
                    </p>
                </div>
            </form>
            <div
                class="text-alert-yellow mt-6 bg-alert-yellow/5 text-tc_sm font-medium flex py-4 w-full px-6 gap-4 border border-alert-yellow rounded-xl"
            >
                <span class="">
                    <svg
                        width="24"
                        height="25"
                        viewBox="0 0 24 25"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M11.9998 9.91576V13.9158M11.9998 17.9158H12.0098M10.6151 4.80748L2.39019 19.0141C1.93398 19.8021 1.70588 20.1961 1.73959 20.5195C1.769 20.8015 1.91677 21.0578 2.14613 21.2246C2.40908 21.4158 2.86435 21.4158 3.77487 21.4158H20.2246C21.1352 21.4158 21.5904 21.4158 21.8534 21.2246C22.0827 21.0578 22.2305 20.8015 22.2599 20.5195C22.2936 20.1961 22.0655 19.8021 21.6093 19.0141L13.3844 4.80748C12.9299 4.02232 12.7026 3.62973 12.4061 3.49788C12.1474 3.38287 11.8521 3.38287 11.5935 3.49788C11.2969 3.62973 11.0696 4.02232 10.6151 4.80748Z"
                            stroke="#F79009"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </span>
                <span>
                    If an account with that email exist, we’ll send you a link
                    to reset your password. Please check your inbox including
                    spam/junk folder.
                </span>
            </div>
        </div>
    </div>
@endsection

@push("scripts")
    <script src="{{ asset("js/axios.min.js") }}"></script>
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
@endpush
