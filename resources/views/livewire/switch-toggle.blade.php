<button type="button"
        class="{{ $switchEnabled ? 'bg-[rgb(var(--primary-color-100))]' : 'bg-primary-10' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none  "
        role="switch"
        aria-checked="{{ $switchEnabled ? 'true' : 'false' }}"
        wire:click="toggleSwitch({{ $component }})">
    <span class="sr-only">Use setting</span>
    <span aria-hidden="true"
          class="{{ $switchEnabled ? 'translate-x-5' : 'translate-x-0' }} pointer-events-none inline-block h-5 w-5 transform rounded-full bg-[rgb(var(--white-color))] shadow ring-0 transition duration-200 ease-in-out"></span>
</button>
