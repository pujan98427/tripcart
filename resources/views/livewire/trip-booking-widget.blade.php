<div class=" rounded-[32px] px-6 py-8 border border-base-20 shadow-6  sticky top-3">
    <span class="text-xl font-semibold mb-1">Starting from <del class="text-base-40">{{$pricing['starting_price']}}</del></span>
    <strong class="text-5xl block">{{$pricing['discount_price']}}</strong>
    <ul class="list-none mt-6 space-y-2">
        @for($i = 0; $i < 4; $i++)
        <li class="flex items-start gap-3 text-sm font-medium">
            <span class="text-[#58C27D]">
                <x-svgs.CheckCicleBrokenSvg />
            </span>Best Price Guaranteed
        </li>
        @endfor
    </ul>
    <x-button class="rounded-lg py-3 w-full px-4 mt-6 lg:uppercase capitalize">Choose your date</x-button>
    <x-button-primary-blue class="rounded-lg py-3 w-full px-4 mt-4 lg:uppercase capitalize ">Inquire Now</x-button-primary-blue>
</div>
