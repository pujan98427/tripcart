<div>
   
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
                setTimeout(() => this.showSuccess = false, 5000);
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
