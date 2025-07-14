{{--    Adult Type --}}
<div class="flex items-center justify-between  gap-x-6 gap-y-2 max-[575px]:flex-wrap ">
    <span class="max-[575px]:order-1 text-[rgb(var(--base-color-100))] text-tc_sm">{{ $translations['No. of'] }} {{ $category->localization ?($category->localization=='Adult' ? $translations['Adult'] : ($category->localization=='Child' ? $translations['Child'] : $category->localization)): ($category->label=='Adult' ? $translations['Adult'] : ($category->label=='Child' ? $translations['Child'] : $category->label)) }}{{$category->age_group?": $category->age_group":''}}
{{--    <span class="max-[575px]:order-1 text-[rgb(var(--base-color-100))] text-tc_sm">{{ $translations['No. of Travelers'] }}        --}}
{{--        <span class="text-base-50"> ({{ $category->localization ?($category->localization=='Adult' ? $translations['Adult'] : ($category->localization=='Child' ? $translations['Child'] : $category->localization)): ($category->label=='Adult' ? $translations['Adult'] : ($category->label=='Child' ? $translations['Child'] : $category->label)) }}{{$category->age_group?": $category->age_group":''}})</span>--}}
            @if($category->description)
            <span
            class="cursor-pointer inline-block text-[rgb(var(--base-color-50))] group relative">
                <x-svgs.TooltipSvg />
                <span
                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-[-20px] w-max max-w-[250px] sm:max-w-[350px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal text-[14px] md:text-[16px] top-[calc(100%_+_20px)] rounded-lg block custom-transition">
                    <span
                        class="border-[12px] -top-6 inline-block drop-shadow-1 absolute max-md:right-[8%] border-transparent border-b-base-90"></span>
                    <span >{{ $category->description }}</span>
                </span>
            </span>
            @endif
    </span>

    @if($showGroupDiscountsMessage)
        <div class="max-[575px]:flex-[100%] max-[575px]:order-3 relative inline-block text-left">
            <div class="relative group">
                <button
                    class="admin font-normal hover:text-[rgb(var(--primary-color-100))]/90 text-[rgb(var(--primary-color-100))] text-tc_xs flex gap-1 items-center">
                    @if (count($groupDiscounts) > 0)
                        <x-svgs.GroupDiscountSvg />
                        <span>{{ $translations['Group Discount'] }}</span>
                    @endif
                </button>
                @if (count($groupDiscounts) > 0)
                    <div class="text-tc_sm absolute invisible opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:auto group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] property left-0 md:left-2/4 top-[calc(100%_+_10px)] md:-translate-x-2/4 z-10 mt-2 w-[300px] sm:w-96  rounded-2xl bg-[rgb(var(--white-color))] drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none custom-transition"
                        style="transition:all .2s cubic-bezier(0.5, 0, 0, 1.25),opacity .15s ease-out">
                        <span
                            class="border-[12px] -top-6 inline-block drop-shadow-1 absolute left-10 sm:left-2/4  -translate-x-2/4  border-transparent border-b-white "></span>
                        <div class="py-5 px-6">
                            <div class="flex items-center justify-between">
                                <strong class="font-medium">{{$translations['No. of']}} {{ $category->localization ?($category->localization=='Adult' ? $translations['Adult'] : ($category->localization=='Child' ? $translations['Child'] : $category->localization)): ($category->label=='Adult' ? $translations['Adult'] : ($category->label=='Child' ? $translations['Child'] : $category->label)) }}</strong>
                                <strong class="font-medium">{{ $translations['Price/Person'] }}</strong>
                            </div>
                            <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>
                            <div class="space-y-4">
                                @foreach ($groupDiscounts as $discount)
                                    <div class="flex items-center justify-between ">
                                        <span class="inline-block">{{ $discount->min_person }} -
                                            {{ $discount->max_person ?: 'Unlimited' }} {{ $translations['Pax'] }}</span>
                                        <span class=" border-b border-base-40 border-dashed max-w-[80px] w-full"></span>
                                        <span class="">{{ $currency }}{{ $discount->price }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
    <div class="max-[575px]:order-2">
        <livewire:counter-component :category="$category" :trip-prices="$tripPrices" :category-id="$category->id" :title="$category->label" :is-initial-category="$isFirstCategory" :counter="$category->counter"
            :oldCount="$oldData" />

    </div>
</div>
