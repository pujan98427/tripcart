@extends("layouts.master", ["class" => "pages"])
@section("content")
    <div class="shadow-11">
        @livewire("header", ["navigations" => $navigations])
    </div>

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
                        <span class="text-alert-red text-tc_xs flex items-start my-2 hidden" id="error-block-wrapper">
                            <span class="inline-block mr-2 align-middle">
                                <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.5 7.47217V4.5555M8.5 10.3888H8.50833M6.75 14.7222L7.96667 16.3444C8.1476 16.5856 8.23807 16.7063 8.34897 16.7494C8.44611 16.7872 8.55389 16.7872 8.65103 16.7494C8.76193 16.7063 8.8524 16.5856 9.03333 16.3444L10.25 14.7222C10.4943 14.3965 10.6164 14.2336 10.7654 14.1092C10.9641 13.9435 11.1986 13.8262 11.4504 13.7668C11.6393 13.7222 11.8429 13.7222 12.25 13.7222C13.4149 13.7222 13.9973 13.7222 14.4567 13.5319C15.0693 13.2781 15.556 12.7914 15.8097 12.1789C16 11.7194 16 11.137 16 9.97217V5.22217C16 3.82204 16 3.12197 15.7275 2.58719C15.4878 2.11679 15.1054 1.73434 14.635 1.49465C14.1002 1.22217 13.4001 1.22217 12 1.22217H5C3.59987 1.22217 2.8998 1.22217 2.36502 1.49465C1.89462 1.73434 1.51217 2.11679 1.27248 2.58719C1 3.12197 1 3.82204 1 5.22217V9.97217C1 11.137 1 11.7194 1.1903 12.1789C1.44404 12.7914 1.93072 13.2781 2.54329 13.5319C3.00272 13.7222 3.58515 13.7222 4.75 13.7222C5.15715 13.7222 5.36072 13.7222 5.54959 13.7668C5.80141 13.8262 6.03593 13.9435 6.23458 14.1092C6.38357 14.2336 6.50571 14.3965 6.75 14.7222Z" stroke="currentcolor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>    </span>
                            <span id="error-title">These credentials do not match our records.</span>
                        </span>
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
        <div id="success-toast-body" class="fixed right-10 bottom-32 transition-transform duration-300 ease-in-out z-[99999] hidden">
            <div class="rounded py-4 px-6 font-medium text-tc_xs bg-[#F6FEF9] border border-[#12B76A]">
                <p>The password reset link has been successfully sent to your email. Please check your inbox.</p>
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
                        const successWrapper = document.getElementById('success-toast-body');
                        successWrapper.classList.remove('hidden');
                        setTimeout(() => {
                            hideSuccessAlert()
                        }, 5000);
                        form.reset();
                    } else {
                        displayErrorMessage(response.data.message);
                    }
                } catch (error) {
                    const errors = error?.response?.data?.errors;
                    if (errors) {
                        const firstError = Object.values(errors)[0];
                        displayErrorMessage(typeof firstError=='object'?firstError[0]:firstError);
                    } else {
                        displayErrorMessage(error?.response?.data?.message || 'An error occurred. Please try again.');
                    }
                } finally {
                    // Remove loading spinner and restore button text
                    hideLoading(submitButton);
                }
            });

        function displayErrorMessage(message) {
            const errorWrapper = document.getElementById('error-block-wrapper');
            const errorTitle = document.getElementById('error-title');
            const newPasswordField = document.querySelector('input[name="email"]').focus();
            if (message) {
                errorTitle.textContent = message;
                errorWrapper.classList.remove('hidden');
            } else {
                errorWrapper.classList.add('hidden');
            }
        }

        function showLoading(button) {
            const errorWrapper = document.getElementById('error-block-wrapper').classList.add('hidden');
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
            hideSuccessAlert();
        }

        function hideLoading(button) {
            button.disabled = false;
            button.innerHTML = 'Reset My Password';
        }

        function hideSuccessAlert(){
            const successWrapper = document.getElementById('success-toast-body');
            successWrapper.classList.add('hidden');
        }
    </script>
@endpush
