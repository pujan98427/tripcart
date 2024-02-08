<div>
    <div class="flex items-center gap-y-4 gap-x-8 md:gap-x-16 justify-between md:flex-nowrap flex-wrap">
        <div class="space-y-2 flex-[0_1_300px]">
            <select class="border border-base-3 p-2" wire:change="selectedItems($event.target.value)">
                @foreach($extra_service_items as $item)
                <option value="{{$item}}">{{$item->title}}</option>
                @endforeach
            </select>
            <p class="mt-2 text-base-90">{{ $this->item->description }}</p>
        </div>
        <div class="space-y-2 flex-[0_1_100px]">

            <strong class="font-semibold ">{{ $this->item->price }}</strong>

        </div>
        <div class=" flex-[1_0_150px]">
            <input value="0" wire:model="quantity" type="number" wire:change='updateQuantity'>
        </div>
    </div>
</div>