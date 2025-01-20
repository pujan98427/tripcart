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
            <label for="company_name" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">Company Name</label>
            <input type="text" id="company_name" wire:model="address.company_name" placeholder="Company Name" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.company_name" />
        </div>

        <div>
            <label for="billing_name" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">Billing Name</label>
            <input type="text" id="billing_name" wire:model="address.billing_name" placeholder="Billing Name" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.billing_name" />
        </div>

        <div>
            <label for="billing_address" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">Billing Address</label>
            <input type="text" id="billing_address" wire:model="address.billing_address" placeholder="Billing Address" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.billing_address" />
        </div>

        <div>
            <label for="city" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">City</label>
            <input type="text" id="city" wire:model="address.city" placeholder="City" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.city" />
        </div>

        <div>
            <label for="state" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">State</label>
            <input type="text" id="state" wire:model="address.state" placeholder="State" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.state" />
        </div>

        <div>
            <label for="country" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">Country</label>
            <input type="text" id="country" wire:model="address.country" placeholder="Country" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.country" />
        </div>

        <div>
            <label for="zip" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">Zip/Postal</label>
            <input type="text" id="zip" wire:model="address.zip" placeholder="Zip/Postal" class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.zip" />
        </div>

        <div>
            <label for="tax_vat_no" class="text-tc_sm leading-6 font-medium text-[rgb(var(--base-color-100))]">Tax/VAT No.</label>
            <input type="text" id="tax_vat_no" wire:model="address.tax_vat_no" placeholder="Tax/VAT No." class="rounded mt-1 sm:mt-3 h-14 border border-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] placeholder-[rgb(var(--base-color-50))] text-sm py-2.5 px-4 w-full">
            <x-validationErrorMessage props="address.tax_vat_no" />
        </div>

        <div>
            <x-button class="px-6 py-2.5 text-tc_sm rounded-lg font-medium">Save Address</x-button>
        </div>
    </form>
</div>
