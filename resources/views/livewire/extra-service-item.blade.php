<div>
    <div class="flex items-center gap-y-4 gap-x-8 md:gap-x-16 justify-between md:flex-nowrap flex-wrap">
        <div class="space-y-2 flex-[0_1_300px]">
            @if(count($extra_service_items) > 1)
                <select class="sass-ui text-sm border-2 border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded-xl" wire:change="selectedItems($event.target.value)">
                    @foreach($extra_service_items as $item)
                    <option value="{{$item}}">{{$item->title}}</option>
                    @endforeach
                </select>
            @else
                <option value="{{$this->item}}" class="text-base font-semibold mb-2 leading-[1.5]">{{$this->item->title}}</option>
            @endif
            <div class="group relative">
                <p class="mt-2 text-sm  line-clamp-2 leading-[1.73] ">{{ $this->item->description }}
                    <x-tooltip>{{ $this->item->description }}</x-tooltip>
                </p>
            </div>
            
        </div>
        <div class="space-y-2 flex-[0_1_100px]">

            <strong class="font-semibold ">{{$currency}}{{ $this->item->price }}</strong>

        </div>
        <div class=" flex-[1_0_150px]">
            <input value="0" wire:model="quantity" type="number" class="rounded-xl shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-sm text-[rgb(var(--base-color-70))] placeholder-[rgba(var(--base-color-70),0.6)] py-2.5 px-4  " wire:change='updateQuantity' min="0">
        </div>
    </div>
</div>
