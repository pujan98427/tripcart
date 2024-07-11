@props(['options', 'initialSelected' => 'Duration'])

<div
    x-data="{
        open: false,
        selected: '{{ $initialSelected }}',
        toggle() {
            this.open = !this.open;
            if (this.open) this.$refs.button.focus();
            else this.close();
        },
        close(focusAfter = null) {
            this.open = false;
            if (focusAfter) focusAfter.focus();
        },
        select(option, value) {
        
            this.selected = option;
            this.close();
            this.$dispatch('selected', { option: option, value: value });
        },
    }"
    x-on:keydown.escape.prevent.stop="close($refs.button)"
    x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
    x-id="['dropdown-button']"
    class="relative w-full"
>
    <button
        x-ref="button"
        x-on:click="toggle()"
        :aria-expanded="open.toString()"
        :aria-controls="$id('dropdown-button')"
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
        :id="$id('dropdown-button')"
        style="display: none"
        class="absolute left-0 mt-2 list-none w-full rounded bg-white shadow-md z-[9999]"
    >
        @foreach($options as $option => $value)
            <li x-on:click="select('{{ $option }}', '{{ $value }}')" class="cursor-pointer px-4 py-2.5 text-left text-sm hover:bg-gray-50">
                {{ $option }}
            </li>
        @endforeach
    </ul>
</div>