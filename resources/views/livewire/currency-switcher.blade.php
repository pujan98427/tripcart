<div
    x-data="{
        options: {{ json_encode($currencies) }},
        isOpen: false,
        openedWithKeyboard: false,
        selectedOption: {{ json_encode($selectedCurrency) }},
        setSelectedOption(option) {
            this.selectedOption = option;
            this.isOpen = false
            this.openedWithKeyboard = false
            this.$refs.hiddenTextField.value = option.value
        },
        hightlightFirstMatchingOption(pressedKey) {
            const option = this.options.find((item) => 
                item.label.toLowerCase().startsWith(pressedKey.toLowerCase()),
            )
            if (option) {
                const index = this.options.indexOf(option)
                const allOptions = document.querySelectorAll('.combobox-option')
                if (allOptions[index]) {
                    allOptions[index].focus()
                }
            }
        },
    }"
    class="text-tc_xs font-normal text-[rgba(var(--base-color-100),1)] fixed right-0 top-2/4 z-[9999] -translate-y-2/4"
    x-on:keydown="hightlightFirstMatchingOption($event.key)"
    x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
    <div class="relative">
        <!-- Trigger Button -->
        <button type="button" role="combobox" class="inline-flex w-full min-w-[102px] items-center justify-between gap-2 whitespace-nowrap shadow-2 pl-2.5 pr-3.5 py-2.5 bg-white transition-colors duration-200 border border-solid border-[rgba(var(--base-color-30),1)] hover:border-[rgba(var(--primary-color-100),1)] focus:border-[rgba(var(--primary-color-100),1)] rounded-s-[50px]" aria-haspopup="listbox" aria-controls="currenciesList" x-on:click="isOpen = ! isOpen" x-on:keydown.down.prevent="openedWithKeyboard = true" x-on:keydown.enter.prevent="openedWithKeyboard = true" x-on:keydown.space.prevent="openedWithKeyboard = true" x-bind:aria-label="selectedOption ? selectedOption.value : 'Please Select a Currency'" x-bind:aria-expanded="isOpen || openedWithKeyboard">
            <span class="text-[20px]" x-text="selectedOption ? selectedOption.symbol : ''"></span>
            <span x-text="selectedOption ? selectedOption.value : 'Please Select'"></span>
            <!-- Chevron -->
            <svg class="transition-transform duration-200" x-bind:class="isOpen ? 'rotate-180' : null" width="12" height="6" viewBox="0 0 12 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 6L0.803849 -9.78799e-07L11.1962 -7.02746e-08L6 6Z" fill="currentColor" />
            </svg>
        </button>

        <!-- Hidden input to grab the selected value -->
        <input id="currency" name="currency" type="text" x-ref="hiddenTextField" hidden />
        <ul x-cloak x-show="isOpen || openedWithKeyboard" id="currenciesList" class="absolute z-10 right-0 top-14 flex max-h-52 w-full min-w-[200px] flex-col overflow-hidden overflow-y-auto bg-white py-1.5 pl-1.5 rounded-s-md shadow-2 small-scroll" role="listbox" aria-label="currencies list" x-on:click.outside="isOpen = false, openedWithKeyboard = false" x-on:keydown.down.prevent="$focus.wrap().next()" x-on:keydown.up.prevent="$focus.wrap().previous()" x-transition x-trap="openedWithKeyboard">
            <template x-for="(item, index) in options" x-bind:key="item.value">
                <li class="combobox-option cursor-pointer inline-flex items-center justify-between gap-6 px-2.5 py-2.5 rounded-s-[50px] transition-colors duration-200 hover:bg-[rgba(var(--base-color-20),1)] focus-visible:bg-[rgba(var(--base-color-20),1)]" role="option" x-on:click="setSelectedOption(item)" x-on:keydown.enter="setSelectedOption(item)" x-bind:id="'option-' + index" tabindex="0">
                    <div class="flex items-center gap-2">
                        <!-- flag -->
                        <span class="text-[20px]" x-text="item.symbol"></span>
                        <!-- label -->
                        <span x-text="item.label"></span>
                        <!-- screen reader 'selected' indicator -->
                        <span class="sr-only" x-text="selectedOption == item ? 'Selected' : null"></span>
                    </div>
                    <!-- Checkmark -->
                    <svg x-cloak x-show="selectedOption.value === item.value" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3327 4L5.99935 11.3333L2.66602 8" stroke="#12B76A" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </li>
            </template>
        </ul>
    </div>
</div>