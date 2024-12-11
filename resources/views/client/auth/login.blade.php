@extends("layouts.master", ["class" => "pages"])
@section("content")
    <div class="shadow-11">
        @livewire("header", ["navigations" => $navigations])
    </div>

    <div class="my-10 md:my-20">
        <div class="max-w-[547px] w-full px-4 rounded-lg mx-auto">
            <h2 class="text-tc_2xl ">Log into Your Account</h2>
            <div class="border-t border-[rgb(var(--base-color-20))] mt-4 mb-6"></div>
            <form class="" id="loginForm" method="POST">
                @csrf
                <div class="space-y-6 mt-4">
                    <div class="relative inputField">
                    
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded-lg px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            placeholder="Email"
                            id="email"
                            type="email"
                            name="email"
                            required
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            Email
                        </label>
                        <p class="text-red-500 mt-1.5 text-tc_sm">Email Error msg here</p>
                        @error("email")
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="relative inputField">
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded-lg px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            name="password"
                            placeholder="Password"
                            type="password"
                            id="password"
                            required
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            Password
                        </label>
                        <p class="text-red-500 mt-1.5 text-tc_sm">password Error msg here</p>

                        @error("password")
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="inputField inline-flex items-center">
                        <span class="inline-flex items-center">
                            <input
                                class="hidden simple-checkbox"
                                type="checkbox"
                                value="1"
                                name="remember-me"
                                id="remember-me"
                            />
                            <label
                                for="remember-me"
                                class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-20))] cursor-pointer w-5 h-5"
                            ></label>
                        </span>
                        <label
                            for="remember-me"
                            class="text-[rgb(var(--base-color-100))] ml-3 text-tc_sm"
                        >
                            Remember me
                        </label>
                    </div>
                    <x-button type="submit" class="py-2.5 !font-bold w-full px-4">
                        Log In
                    </x-button>
                    <p class="text-tc_xs text-center">
                        <a
                            href="{{ route("client.forgot.password") }}"
                            class="underline underline-offset-4 text-[rgb(var(--primary-color-100))] font-medium hover:underline"
                        >
                            Forgot your password?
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
                                    .closest('.inputField')
                                    .appendChild(errorElement);
                            }
                        });
                    } else {
                        // Handle generic error message
                        displayErrorMessage(
                            error?.response?.data?.message ||
                                'An error occurred. Please try again.',
                        );
                    }
                }
            });

        function displayErrorMessage(message) {
            const submitButton = document.querySelector(
                'button[type="submit"]',
            );
            if (!submitButton) return;

            // Remove existing error messages near the submit button
            const existingError = submitButton.nextElementSibling;
            if (
                existingError &&
                existingError.classList.contains('error-message')
            ) {
                existingError.remove();
            }

            // Create new error message element
            const errorContainer = document.createElement('div');
            errorContainer.classList.add(
                'error-message',
                'text-red-500',
                'text-center',
                'mt-2',
            );
            errorContainer.textContent = message;

            // Insert error message after the submit button
            submitButton.after(errorContainer);
        }
    </script>
@endpush
