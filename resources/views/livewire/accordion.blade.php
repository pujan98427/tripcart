<div class="accordion"  x-data="{ open: @entangle('activeAccordion') }">
    <div class="flex justify-between items-center gap-4 cursor-pointer accordion-title"  @click="open = !open">
        <h3 class="text-xl font-medium text-base-90">{{$title}}</h3>
        <span class="text-[rgb(var(--base-color-50))] transition-all duration-300 ease-in-out"   :class="{ 'rotate-0': open, 'rotate-180': !open }">
            <x-svgs.ChevronDownSvg />
        </span>
    </div>
    {{-- x-transition:enter="transition ease-out duration-100"
    x-transition:enter-start="opacity-0 scale-90"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-90" --}}
     

        <div class="transition-all mt-4 duration-300 ease-in-out editor-content accordion-content " x-show="open"
        x-transition:enter="transition ease-out duration-300 transform opacity-0 scale-95" 
        x-transition:enter-start="opacity-0 scale-95" 
        x-transition:enter-end="opacity-100 scale-100" 
        x-transition:leave="transition ease-in duration-300 transform opacity-100 scale-100" 
        x-transition:leave-start="opacity-100 scale-100" 
        x-transition:leave-end="opacity-0 scale-95"
   
        >
            <x-editor-description :content="$description" />
        </div>

</div>
