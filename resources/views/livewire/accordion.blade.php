<div class="">
    <div class="flex justify-between items-center gap-4 cursor-pointer" wire:click="$toggle('activeAccordion')">
        <x-slot name="accordionTitle">{{ $this->question }}</x-slot>
        <span class="text-base-50 transition-all duration-300 ease-in-out"
            :class="activeAccordion ? 'rotate-0' : 'rotate-180'">
            <x-svgs.ChevronDownSvg />
        </span>
    </div>

    @if($activeAccordion)
    <div class="transition-all duration-300 ease-in-out">
        <x-slot name="content"></x-slot>
    </div>
    @endif
</div>

@script
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Livewire.on('updatedActiveAccordion', isActive => {
            // Handle the event if needed, for example, console.log the updated value
            console.log('Active Accordion Updated:', isActive);
        });
    });
</script>

@endscript