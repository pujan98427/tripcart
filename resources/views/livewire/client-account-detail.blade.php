<div>
    <form class="space-y-6" action="">
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                    for="first_name"
                >
                First Name  <span class="text-alert-red"> * </span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))]  text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full "
                    type="string"
                    placeholder="First Name"
                    value="James T."
                />
              
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                    for="first_name"
                >
                Last Name <span class="text-alert-red"> * </span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))]  text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full "
                    type="string"
                    placeholder="Last Name"
                    value="Hamilton"
                />
              
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                    for="email"
                >
                Email <span class="text-alert-red"> * </span>
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))]  text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full "
                    type="string"
                    placeholder="james@website.com"
                />
              
            </div>
        </div>
    </form>
    <div class="border-t border-[rgb(var(--base-color-20))] mt-6 mb-8"></div>
    <h2 class="text-tc_lg text-[rgb(var(--base-color-100))]">Change Password?</h2>
    <p class="text-tc_sm mt-2">Please enter your current password to change your password.</p>
    <form class="space-y-6 mt-6" action="">
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                    for="first_name"
                >
                Current Password
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))]  text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full "
                    type="password"
                    placeholder="********"
                />
              
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                    for="first_name"
                >
                New Password
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))]  text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full "
                    type="password"
                    placeholder="********"
                />
              
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
            <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                    for="email"
                >
                Confirm New Password
                </label>
            </div>
            <div class="sm:flex-1">
                <input
                    class="rounded shadow-1 h-14 border border-[rgb(var(--base-color-20))]  text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full "
                    type="password"
                    placeholder="*******"
                />
               
              
            </div>
        </div>
        <div class="sm:max-w-[calc(100%_-_296px)] sm:ml-auto pt-2">
            <x-button type="submit" class=" px-6 py-2.5">Save Details</x-button>
        </div>
    </form>
</div>
