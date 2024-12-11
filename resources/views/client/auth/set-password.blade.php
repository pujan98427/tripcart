@extends("layouts.master", ["class" => "pages"])
@section("content")
    {{--
        <div class="shadow-11">
        @livewire("header", ["navigations" => $navigations])
        </div>
    --}}
    <div class="my-10 md:my-20">
        <div class="max-w-[547px] w-full px-4 rounded-lg mx-auto">
            <h2 class="text-tc_2xl text-center">
                {{-- Welcome {{ explode(" ", $client->name)[0] }}, --}}
                Let's create your Password
            </h2>
            <div class="border-t border-[rgb(var(--base-color-20))] mt-4 mb-6"></div>
            <form class="" id="createPassword">
                <div class="space-y-6 mt-4">
                    <div class="relative">
                        <input
                            readonly
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded-lg px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            type="email"
                            value="{{ $client->email }}"
                            placeholder="Email Address"
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            Email Address
                        </label>
                    </div>

                    <div class="relative">
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded-lg px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            name="password"
                            placeholder="New Password"
                            type="password"
                            required
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            New Password
                        </label>
                        <p class="text-red-500 mt-1.5 text-tc_sm">password Error msg here</p>
                    </div>

                    <div class="mb-4 relative">
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded-lg px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            name="password_confirmation"
                            placeholder="Confirm Password"
                            type="password"
                            required
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            New Password
                        </label>
                        <p class="text-red-500 mt-1.5 text-tc_sm">password Error msg here</p>
                    </div>

                    <x-button type="submit" class="py-2.5 w-full px-4">
                        Change Password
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
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                            },
                        },
                    );

                    // Redirect if account URL exists
                    if (response?.data?.account) {
                        window.location.href = response.data.account;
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
                                input.closest('.').appendChild(errorElement);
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
@endpush
