@props(['options', 'type','class' => ''])
<?php $id = $type; ?>
<div
    x-data="{
        open: false,
        selected: '{{ $id }}',
        toggle() {
            this.open = !this.open;
            if (this.open) this.$refs.button.focus();
            else this.close();
        },
        close(focusAfter = null) {
            this.open = false;
            if (focusAfter) focusAfter.focus();
        },
        select(option, value, type) {
            this.selected = option;
            this.close();
            this.$dispatch('selected', { option: option, value: value, type: type });
        },
    }"
    x-on:keydown.escape.prevent.stop="close($refs.button)"
    x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
    x-id="['dropdown-button']"
    class="relative w-full {{ $class }}"
>
    <button
        x-ref="button"
        x-on:click="toggle()"
        :aria-expanded="open.toString()"
        type="button"
        class="flex items-center justify-between font-normal gap-2 bg-white py-2.5 w-full"
    >
        <span x-text="selected"></span>
        <span class="inline-block text-base-50 rotate-180">
            <x-svgs.ChevronDownSvg />
        </span>
    </button>
    <ul
        x-ref="panel"
        x-show="open"
        x-transition.origin.top.left
        x-on:click.outside="close($refs.button)"
        style="display: none"
        class="absolute left-0 mt-2 list-none w-full rounded bg-white shadow-md z-[999]"
    >
        @foreach($options as $option => $value)
            <li x-on:click="select('{{ $option }}', '{{ $value }}', '{{ $type }}')" class="cursor-pointer px-4 py-2.5 text-left text-tc_xs hover:bg-gray-50">
                {{ $option }}
            </li>
        @endforeach
    </ul>
</div>
