<div class="">
    @foreach (range(1, 2) as $x)
        <div
            class="flex items-center max-sm:flex-wrap gap-y-4 gap-x-8 lg:max-xl:gap-x-10 md:gap-x-16 md-lg justify-between"
        >
            <div class="relative sm:max-w-[300px] lg:max-w-[200px] xl:max-w-[300px] max-sm:w-full">
                <h3 class="text-tc_sm">Double Bed Room</h3>
                <p class="mt-2 text-tc_sm addon-description leading-[1.73]">
                    Experience travel without the burden – our Porter Services
                    are here to make your journey effortless.
                </p>
            </div>
            <div class="max-sm:flex-1">
                <strong class="font-semibold text-tc_sm  ">
                    $1,239
                </strong>
                <p class="text-tc_sm ">per travellers</p>
            </div>
            <div
                class="flex item-center justify-between gap-4 sm:flex-[0_1_128px]"
            >
                <input
                    value="0"
                    wire:model="quantity"
                    type="number"
                    class="max-w-32 sm:max-w-none rounded-xl shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] sm:w-full text-tc_xs text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] py-2.5 px-4"
                    wire:change="updateQuantity"
                    min="0"
                />
            </div>
        </div>
        @if (! $loop->last)
            <div
                class="border-b border-[rgb(var(--base-color-30))] my-4 md:my-6"
            ></div>
        @endif
    @endforeach
</div>
