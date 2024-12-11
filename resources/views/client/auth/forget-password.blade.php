@extends("layouts.master", ["class" => "pages"])
@section("content")
    {{--
        <div class="shadow-11">
        @livewire("header", ["navigations" => $navigations])
        </div>
    --}}
    <div class="my-10 md:my-20">
        <div class="max-w-[547px] w-full px-4 rounded-lg mx-auto">
            <div
            class="text-[rgb(var(--base-color-100))]  bg-alert-yellow/5 text-tc_sm font-medium  p-4 w-full border border-alert-yellow rounded-lg"
        >
           
            <span>
                If an account with that email exist, we’ll send you a link
                    to reset your password. Please check your inbox including
                spam/junk folder.
            </span>
        </div>
            <h2 class="mt-6 text-tc_2xl ">Reset your Password</h2>
            <div class="border-t border-[rgb(var(--base-color-20))] mt-4 mb-6"></div>
            <form class="" id="forgetPassword">
                <div class="space-y-6 mt-4">
                    <div class="relative">
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded-lg px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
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

                    <x-button type="submit" class="py-2.5 !font-bold w-full px-4">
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
