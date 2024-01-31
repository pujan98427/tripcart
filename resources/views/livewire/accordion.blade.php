<div class="">
    <div class="flex justify-between items-center gap-4 cursor-pointer" wire:click="$toggle('activeAccordion')">
        <h3 class="text-xl font-medium text-base-90">{{$title}}</h3>
        <span class="text-base-50 transition-all duration-300 ease-in-out {{$activeAccordion ? 'rotate-0' : 'rotate-180'}}">
            <x-svgs.ChevronDownSvg />
        </span>
    </div>

    @if($activeAccordion)
        <div class="transition-all mt-4 duration-300 ease-in-out">
            <x-editor-description :content="$description" />
        </div>
    @endif
</div>

@push('styles')
    <style>
     
    </style>
@endpush
