<div class="accordion" x-data="{ open: false }" @state-show-all-faqs.window="open = $event.detail">
<style>
    .accordion-content :is(ul, ol) {
        padding-left: 20px;
    }
</style>
    <div
        class="flex justify-between items-center gap-4 cursor-pointer accordion-title"
        @click="open = !open"
    >
        <h3 class="text-tc_lg !font-medium text-base-90">{{ $title }}</h3>
        <span
            class="text-[rgb(var(--base-color-50))] transition-all duration-300 ease-in-out"
            :class="{ 'rotate-0': open, 'rotate-180': !open }"
        >
            <x-svgs.ChevronDownSvg />
        </span>
    </div>
    <div
        class=" mt-4 overflow-hidden  editor-content accordion-content"
        x-show="open"
        x-transition:enter="transition-all duration-300 ease-out"
        x-transition:enter-start="opacity-0 max-h-0"
        x-transition:enter-end="opacity-100 max-h-[10000px]"
        x-transition:leave="transition-all duration-150 ease-in"
        x-transition:leave-start="opacity-100 max-h-[10000px]"
        x-transition:leave-end="opacity-0 max-h-0"
        x-cloak
    >
        <x-editor-description :content="$description" />
    </div>
</div>
