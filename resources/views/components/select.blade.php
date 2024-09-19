@props([
    "options",
    "type",
    "class" => "",
])

<?php $id = $type; ?>

<div
    x-data="{
        open: false,
        selected: '{{ $id }}',
        toggle() {
            this.open = ! this.open
            if (this.open) {
                document.querySelector('.dropdown-button').focus()
            } else {
                this.close()
            }
        },
        close(focusAfter = null) {
            this.open = false
            if (focusAfter) focusAfter.focus()
        },
        select(option, value, type) {
            this.selected = option
            this.close()
            this.$dispatch('selected', { option: option, value: value, type: type })
        },
    }"
    x-on:keydown.escape.prevent.stop="close(document.querySelector('.dropdown-button'))"
    x-on:blur.window="! document.querySelector('.dropdown-panel').contains($event.target) && close()"
    class="w-full {{ $class }}"
>
    <button
        x-on:click="toggle()"
        :aria-expanded="open.toString()"
        type="button"
        class="dropdown-button flex items-center justify-between font-normal gap-2 bg-white w-full"
    >
        <span x-html="selected"></span>
        <span class="inline-block text-base-50 rotate-180">
            <x-svgs.ChevronDownSvg />
        </span>
    </button>
    <ul
        class="dropdown-panel absolute [&>*:not(:last-child)]:border-b left-0 mt-2 list-none w-full rounded bg-white shadow-md z-[999]"
        x-show="open"
        x-transition.origin.top.left
        x-on:click.outside="close(document.querySelector('.dropdown-button'))"
        x-on:click.away="close(document.querySelector('.dropdown-button'))"
        style="display: none"
    >
        @foreach ($options as $option => $value)
            <li
                x-on:click="select('{{ $option }}', '{{ $value }}', '{{ $type }}')"
                class="cursor-pointer px-4 py-2.5 text-left border-[rgb(var(--base-color-30))] hover:bg-[rgba(var(--primary-color-100),0.1)]"
            >
                {!! $option !!}
            </li>
        @endforeach
    </ul>
</div>
