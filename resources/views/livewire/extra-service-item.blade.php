<div class="">
   
     @if(count($extra_service_items) > 1)
        <div class="flex flex-wrap  items-center gap-4 sm:gap-6 mb-6">
            <h3 class="text-tc_xl">{{$extraService->title}}</h3>
            <select class="sass-ui text-tc_xs border-2 border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-10  rounded-xl" wire:change="selectedItems($event.target.value)">
                @foreach($extra_service_items as $item)
                    <option value="{{$item}}">{{$item->title}}</option>
                @endforeach
            </select>
        </div>
    @endif
        <div class=" flex sm:items-center flex-col sm:flex-row gap-y-4 gap-x-8 md:gap-x-16 sm:justify-between  ">
            <div class="space-y-2 flex-1">
                <div class="flex flex-wrap gap-6 group relative {{ !$activeItem->description?'items-center':'' }}">
                    @if ($activeItem->image)
                        <figure class="addon-image max-w-[120px]">
                            <img class="rounded-2xl  object-cover" src="{{$activeItem->image}}" alt="addon image">
                        </figure>
                    @endif
                    <div class="flex-1">
                        <h4 class="text-tc_lg"> 
                            {{$activeItem->title}}  </h4>
                        @if (strlen($activeItem->description) > 125 && !$showFullDescription)
                            <p class="mt-2 text-tc_xs addon-description leading-[1.73] ">
                                {{ substr($activeItem->description, 0, 125) }}...
                                {{-- <x-tooltip>{{ $this->item->description }}</x-tooltip> --}}
                            </p>
                            <button class="underline-offset-4 text-tc_sm mt-3 font-medium hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90" wire:click="showHideDescription">Read More</button>
                        @else
                            <p class="mt-2 text-tc_xs addon-description leading-[1.73] ">
                                {{ $activeItem->description }}
                                {{-- <x-tooltip>{{ $this->item->description }}</x-tooltip> --}}
                            </p>
                            @if (strlen($activeItem->description) > 125)
                                <button class="underline-offset-4 text-tc_sm mt-3 font-medium hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90" wire:click="showHideDescription">Show Less</button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex item-center justify-between gap-4 sm:block sm:flex-[0_1_128px]">
                <strong class="font-semibold self-center  sm:block   text-tc_lg sm:text-right">{{$currency}}{{ $activeItem->price }}</strong>
                <input value="0" wire:model="quantity" type="number" class=" max-w-32 sm:max-w-none rounded-xl sm:mt-4 shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] sm:w-full text-tc_xs text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] py-2.5 px-4  " wire:change='updateQuantity' min="0">
            </div>
        </div>
</div>
