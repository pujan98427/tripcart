<div>
    <form wire:submit.prevent="updateDetails" class="space-y-6" 
    x-data="{ 
        passwordStates: {
            current: false,
            new: false,
            confirm: false
        },
        togglePassword(field) {
            this.passwordStates[field] = !this.passwordStates[field];
        }
    }"
    >
        @csrf

        <!-- First Name -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="first_name"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    {{ translation('first-name') }}
                    <span class="text-alert-red">*</span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="text"
                    id="first_name"
                    wire:model="first_name"
                    placeholder="{{ translation('first-name') }}"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                <x-validationErrorMessage props="first_name" />
            </div>
        </div>

        <!-- Last Name -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="last_name"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    {{ translation('last-name') }}
                    <span class="text-alert-red">*</span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="text"
                    id="last_name"
                    wire:model="last_name"
                    placeholder="{{ translation('last-name') }}"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                <x-validationErrorMessage props="last_name" />
            </div>
        </div>

        <!-- Email (Read-Only) -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="email"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    {{ translation('email') }}
                    <span class="text-alert-red">*</span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="email"
                    readonly
                    value="{{ auth()->user()->email }}"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
            </div>
        </div>

        <div
            class="border-t border-[rgb(var(--base-color-20))] mt-6 mb-8"
        ></div>

        <!-- Password Section -->
        <div>
            <h2 class="text-tc_lg text-[rgb(var(--base-color-100))]">
                {{ translation('change-password') }}?
            </h2>
            <p class="text-tc_sm mt-2">
                {{ translation('please-enter-your-current-password-to-change-your-password') }}
            </p>
        </div>

        <!-- Current Password -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="current_password"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    {{ translation('current-password') }}
                </label>
            </div>
            <div class="sm:flex-1">
                <div class="relative">
                <input
                    :type="passwordStates.current ? 'text' : 'password'"
                    id="current_password"
                    wire:model="current_password"
                    placeholder="********"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                <span
                class="pw-icon absolute text-base-50 right-4 top-1/2 -translate-y-1/2 cursor-pointer"
                @click="togglePassword('current')"
                    >
                        <span x-show="!passwordStates.current" x-cloak>
                            <x-svgs.EyeSvg 
                                class="stroke-base-50 w-5"
                            />
                        </span>
                        <span x-show="passwordStates.current" x-cloak>   
                            <x-svgs.EyeOffSvg class="stroke-base-50 w-5"  />
                        </span>
                    </span>
                </div>
                <x-validationErrorMessage props="current_password" />
            </div>
        </div>

        <!-- New Password -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="new_password"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    {{ translation('new-password') }}
                </label>
            </div>
            <div class="sm:flex-1">
                <div class="relative">
                <input
                    :type="passwordStates.new ? 'text' : 'password'"
                    id="new_password"
                    wire:model="new_password"
                    placeholder="********"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                <span
                class="pw-icon absolute text-base-50 right-4 top-1/2 -translate-y-1/2 cursor-pointer"
                @click="togglePassword('new')"
                    >
                        <span x-show="!passwordStates.new" x-cloak>
                            <x-svgs.EyeSvg 
                                class="stroke-base-50 w-5"
                            />
                        </span>
                        <span x-show="passwordStates.new" x-cloak>   
                            <x-svgs.EyeOffSvg class="stroke-base-50 w-5"  />
                        </span>
                    </span>
                </div>
                <x-validationErrorMessage props="new_password" />
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="new_password_confirmation"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    {{ translation('confirm-new-password') }}
                </label>
            </div>
            <div class="sm:flex-1">
                <div class="relative">
                <input
                    :type="passwordStates.confirm ? 'text' : 'password'"
                    id="new_password_confirmation"
                    wire:model="new_password_confirmation"
                    placeholder="********"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                <span
                class="pw-icon absolute text-base-50 right-4 top-1/2 -translate-y-1/2 cursor-pointer"
                @click="togglePassword('confirm')"
                    >
                        <span x-show="!passwordStates.confirm" x-cloak>
                            <x-svgs.EyeSvg 
                                class="stroke-base-50 w-5"
                            />
                        </span>
                        <span x-show="passwordStates.confirm" x-cloak>   
                            <x-svgs.EyeOffSvg class="stroke-base-50 w-5"  />
                        </span>
                    </span>
                </div>
                <x-validationErrorMessage props="new_password_confirmation" />
            </div>
        </div>

        <!-- Submit Button -->
        <div class="sm:max-w-[calc(100%_-_296px)] sm:ml-auto pt-2">
            <x-button
                type="submit"
                class="px-6 py-2.5 text-tc_sm rounded-lg font-semibold"
            >
                {{ translation('save-details') }}
            </x-button>
        </div>
    </form>


    <div 
    x-data="{
        showSuccess: false,
        showError: false,
        successMessage: '',
        errorMessage: '',
        init() {
            Livewire.on('showMessage', (message) => {
                this.successMessage = message;
                this.showSuccess = true;
                setTimeout(() => this.showSuccess = false,5000);
            });
            
            Livewire.on('showError', (error) => {
                this.errorMessage = error;
                this.showError = true;
                setTimeout(() => this.showError = false, 5000);
            });
        }
    }"
    class="fixed right-10 bottom-32 z-[99999]"
>
    <!-- Success Message -->
    <div 
        x-show="showSuccess"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform translate-x-full opacity-0"
        x-transition:enter-end="transform translate-x-0 opacity-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="transform translate-x-0 opacity-100"
        x-transition:leave-end="transform translate-x-full opacity-0"
        class="success-alert"
    >
        <div class="rounded py-4 px-6 font-medium text-tc_xs bg-[#F6FEF9] border border-[#12B76A]">
            <p x-text="successMessage"></p>
        </div>
    </div>

    <!-- Error Message -->
    <div 
        x-show="showError"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform translate-x-full opacity-0"
        x-transition:enter-end="transform translate-x-0 opacity-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="transform translate-x-0 opacity-100"
        x-transition:leave-end="transform translate-x-full opacity-0"
        class="error-alert"
    >
        <div class="rounded py-4 px-6 font-medium text-base-100 text-tc_sm bg-alert-red/10 border border-alert-red">
            <p x-text="errorMessage"></p>
        </div>
    </div>
</div>

</div>
