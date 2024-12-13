<div>
    <form wire:submit.prevent="updateDetails" class="space-y-6">
        @csrf

        <!-- First Name -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="first_name"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    First Name
                    <span class="text-alert-red">*</span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="text"
                    id="first_name"
                    wire:model="first_name"
                    placeholder="First Name"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                @error("first_name")
                    <span class="text-alert-red text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Last Name -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="last_name"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    Last Name
                    <span class="text-alert-red">*</span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="text"
                    id="last_name"
                    wire:model="last_name"
                    placeholder="Last Name"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                @error("last_name")
                    <span class="text-alert-red text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Email (Read-Only) -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="email"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    Email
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
        <h2 class="text-tc_lg text-[rgb(var(--base-color-100))]">
            Change Password?
        </h2>
        <p class="text-tc_sm mt-2">
            Please enter your current password to change your password.
        </p>

        <!-- Current Password -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="current_password"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    Current Password
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="password"
                    id="current_password"
                    wire:model="current_password"
                    placeholder="********"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                @error("current_password")
                    <span class="text-alert-red text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- New Password -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="new_password"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    New Password
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="password"
                    id="new_password"
                    wire:model="new_password"
                    placeholder="********"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                @error("new_password")
                    <span class="text-alert-red text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    for="password_confirmation"
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                >
                    Confirm New Password
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    type="password"
                    id="password_confirmation"
                    wire:model="password_confirmation"
                    placeholder="********"
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full"
                />
                @error("password_confirmation")
                    <span class="text-alert-red text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Submit Button -->
        <div class="sm:max-w-[calc(100%_-_296px)] sm:ml-auto pt-2">
            <button
                type="submit"
                class="bg-blue-500 text-white px-6 py-2.5 rounded"
            >
                Save Details
            </button>
        </div>
    </form>

    <!-- Flash Messages -->
    @if (session()->has("message"))
        <div class="text-green-500 mt-4">{{ session("message") }}</div>
    @endif

    @if (session()->has("error"))
        <div class="text-red-500 mt-4">{{ session("error") }}</div>
    @endif
</div>
