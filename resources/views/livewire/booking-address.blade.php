<div>
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form wire:submit.prevent="submit" class="grid grid-cols-1 sm:grid-cols-2 sm:gap-y-8 sm:gap-x-6 gap-4">
        <div>
            <label for="company_name" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('company-name') }}</label>
            <input type="text" id="company_name" wire:model="address.company_name" placeholder="{{ translation('company-name') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.company_name" />
        </div>

        <div>
            <label for="billing_name" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('billing-name') }}</label>
            <input type="text" id="billing_name" wire:model="address.billing_name" placeholder="{{ translation('billing-name') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.billing_name" />
        </div>

        <div>
            <label for="billing_address" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('billing-address') }}</label>
            <input type="text" id="billing_address" wire:model="address.billing_address" placeholder="{{ translation('billing-address') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.billing_address" />
        </div>

        <div>
            <label for="city" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('city') }}</label>
            <input type="text" id="city" wire:model="address.city" placeholder="{{ translation('city') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.city" />
        </div>

        <div>
            <label for="state" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('state') }}</label>
            <input type="text" id="state" wire:model="address.state" placeholder="{{ translation('state') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.state" />
        </div>

        <div>
            <label for="country" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('country') }}</label>
            <input type="text" id="country" wire:model="address.country" placeholder="{{ translation('country') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.country" />
        </div>

        <div>
            <label for="zip" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('zip-postal') }}</label>
            <input type="text" id="zip" wire:model="address.zip" placeholder="{{ translation('zip-postal') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.zip" />
        </div>

        <div>
            <label for="tax_vat_no" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">{{ translation('tax-vat-no') }}</label>
            <input type="text" id="tax_vat_no" wire:model="address.tax_vat_no" placeholder="{{ translation('tax-vat-no') }}" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.tax_vat_no" />
        </div>

        <div>
            <x-button class="px-6 py-2.5 text-tc_sm rounded-lg font-medium">{{ translation('save-address') }}</x-button>
        </div>
    </form>
</div>
