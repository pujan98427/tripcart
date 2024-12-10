@extends("layouts.master", ["class" => "pages"])
@section("content")
<div class="shadow-11">
    @livewire("header", ["navigations" => $navigations])
</div>
     
          <div class="mx-4 my-20">
              <div
                  class="max-w-[530px] w-full   px-6  rounded-lg mx-auto "
              >
                  <h2 class="text-tc_2xl text-center ">Log into Your Account</h2>
                  <form class="mt-8" id="loginForm" method="POST">
                      @csrf
                      <div class="space-y-6 mt-4">
                          <div class="mb-4 pw-hide relative">
                           
                            {{-- <input type="text" name="name" id="name" class="block w-full rounded bg-white px-3 py-1.5 h-[54px]  text-gray-900 outline outline-1 -outline-offset-1 outline-base-30 placeholder:placeholder-base-50 focus:outline focus:outline-1  focus:-outline-offset-2 focus:outline-[rgb(var(--primary-color-100))] text-tc_sm" placeholder="Email"  id="email"  type="email" 
                            name="email"  required />
                            <label for="name" class="absolute -top-2 left-2 inline-block rounded-lg bg-white px-1 text-xs  text-[rgb(var(--base-color-100))]">Email</label> --}}
                            <input
                                class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-30))] rounded-md px-3 py-2 transition duration-300 ease focus:placeholder:text-white  focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none  focus:!shadow-none"   placeholder="Email"
                                  id="email"  type="email" 
                            name="email"  required />
                                <label class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95">
                                Email
                                </label>
                             
                              @error("email")
                                  <small class="text-danger">
                                      {{ $message }}
                                  </small>
                              @enderror
                          </div>
                          <div class="mb-4 pw-hide relative">

                            <input
                                class="peer w-full h-[54px] bg-transparent placeholder:text-base-30 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-30))] rounded-md px-3 py-2 transition duration-300 ease focus:placeholder:text-white  focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none  focus:!shadow-none"  name="password"
                                placeholder="Password"
                                type="password"
                                id="password"
                                required />
                                <label class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95">
                                    Password
                                </label>
                             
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
@endpush