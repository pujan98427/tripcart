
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
           this.$wire.handleSetCurrency(option.code).then(() => {
               window.location.reload();
            });
            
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
    class="currency-switcher text-tc_xs font-normal text-[rgba(var(--base-color-100),1)] {{ $isSticky ? 'currency-switcher--sticky hidden lg:block fixed right-0 top-2/4 z-20 isolate -translate-y-2/4' : '' }} {{ $isSticky && !$displayStickyCurrencySwitcher ? '!hidden' : '' }}"
    x-on:keydown="hightlightFirstMatchingOption($event.key)"
    x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
    <div class="relative">
        <!-- Trigger Button -->
        <button type="button" role="combobox" class="inline-flex max-w-[102px] items-center gap-2 whitespace-nowrap bg-white transition-colors duration-200 border border-solid border-[rgba(var(--base-color-30),1)] hover:border-[rgba(var(--primary-color-100),1)] focus:border-[rgba(var(--primary-color-100),1)] {{ !$isSticky ? 'px-2 py-1 w-fit rounded-[60px] mb-2.5 leading-[26px]' : 'shadow-2 w-full rounded-s-[50px] pl-2.5 pr-3.5 py-2.5' }}" aria-haspopup="listbox" aria-controls="currenciesList" x-on:click="isOpen = ! isOpen" x-on:keydown.down.prevent="openedWithKeyboard = true" x-on:keydown.enter.prevent="openedWithKeyboard = true" x-on:keydown.space.prevent="openedWithKeyboard = true" x-bind:aria-label="selectedOption ? selectedOption.code : 'Please Select a Currency'" x-bind:aria-expanded="isOpen || openedWithKeyboard">
            <span class="rounded-full w-5 h-5 aspect-square overflow-hidden flex items-center justify-center">
                <span class="text-[30px]" x-text="selectedOption ? selectedOption.flag : ''"></span>
            </span>
            </span>
            <span x-text="selectedOption ? selectedOption.code : 'Please Select'"></span>
            <!-- Chevron -->
            <svg x-show="options.length > 0" class="transition-transform duration-200" x-bind:class="isOpen ? 'rotate-180' : null" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 6L8 10L12 6" stroke="#7D89AF" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

        </button>

        <!-- Hidden input to grab the selected value -->
        <input id="currency" name="currency" type="text" x-ref="hiddenTextField" hidden />

        <ul x-cloak x-show="(isOpen || openedWithKeyboard) && options.length > 0" id="currenciesList" class="absolute z-10 flex max-h-52 w-full flex-col overflow-hidden overflow-y-auto bg-white shadow-2 small-scroll {{ !$isSticky ? 'top-10 rounded-md left-0 max-w-[150px]' : 'top-11 rounded-s-md py-1.5 pl-1.5 right-0 min-w-[150px]' }}" role="listbox" aria-label="currencies list" x-on:click.outside="isOpen = false, openedWithKeyboard = false" x-on:keydown.down.prevent="$focus.wrap().next()" x-on:keydown.up.prevent="$focus.wrap().previous()" x-transition x-trap="openedWithKeyboard">
            <template x-for="(item, index) in options" x-bind:key="item.code">
                <li class="combobox-option cursor-pointer inline-flex items-center justify-between gap-6 px-2.5 py-2.5  transition-colors duration-200 hover:bg-[rgba(var(--base-color-20),1)] focus-visible:bg-[rgba(var(--base-color-20),1)] {{ !$isSticky ? 'rounded-none' : 'rounded-s-[50px]' }}" role="option" x-on:click="setSelectedOption(item)" x-on:keydown.enter="setSelectedOption(item)" x-bind:id="'option-' + index" tabindex="0">
                    <div class="flex items-center gap-2">
                        <!-- flag -->
                         <span class="rounded-full w-5 h-5 aspect-square overflow-hidden flex items-center justify-center">
                            <span class="text-[30px]" x-text="item.flag"></span>
                         </span>
                        <!-- label -->
                        <span x-text="item.code"></span>
                        <!-- screen reader 'selected' indicator -->
                        <span class="sr-only" x-text="selectedOption == item ? 'Selected' : null"></span>
                    </div>
                    <!-- Checkmark -->
                    <svg x-cloak x-show="selectedOption.code === item.code" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3327 4L5.99935 11.3333L2.66602 8" stroke="#12B76A" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </li>
            </template>
        </ul>
    </div>
</div>
