<div class=" rounded-[32px] px-6 py-8 border bg-[rgb(var(--white-color))]  border-[rgb(var(--base-color-20))] z-[1] shadow-6  relative top-3">
    @if ($pricing['discount_percentage']>0)
        <div class="absolute h-[150px] w-[150px] overflow-hidden -right-2.5 -top-2.5
        before:top-0 before:left-9 before:border-t-transparent before:border-r-transparent   before:absolute before:-z-[1] before:content-['']  before:border-[5px] before:border-[#B1492A]
            after:bottom-9 after:border-t-transparent after:border-r-transparent after:right-0 after:absolute after:-z-[1] after:content-['']   after:border-[5px] after:border-[#B1492A]
        ">
            <span class="bg-[#FF754C] text-center absolute text-xs font-bold  -left-[25px] w-[255px] rotate-45 top-[30px] text-[rgb(var(--white-color))] px-2.5 py-1.5
            ">{{ $pricing['discount_percentage'] }}% OFF</span>
        </div>
    @endif
    @if($pricing['starting_price'])
    <div class="">
        <div class="">
            <span class="text-xl font-semibold mb-1"> From <del
                        class="text-[rgba(var(--base-color-70),0.4)]">{{$currency}}{{$pricing['starting_price']}}</del></span>
            <strong class="text-5xl block">{{$currency}}{{$pricing['discount_price']}}</strong>
        </div>
        {{-- <div class="">
            <span class="text-xl font-semibold mb-1"> From <del class="text-[rgb(var(--base-color-40))]">{{$pricing['starting_price']}}</del></span>
            <strong class="text-5xl block">{{$pricing['discount_price']}}</strong>
        </div> --}}
    </div>
    @endif

    <ul class="list-none  space-y-2 {{$pricing['starting_price'] ? 'mt-6' : ''  }} ">
        {{-- @for($i = 0; $i < 4; $i++) --}}
        <li class="flex items-start gap-3 text-sm font-medium">
            <span class="text-[#58C27D]">
                <x-svgs.CheckCicleBrokenSvg />
            </span>Best Price Guaranteed
        </li>
        <li class="flex items-start gap-3 text-sm font-medium">
            <span class="text-[#58C27D]">
                <x-svgs.CheckCicleBrokenSvg />
            </span>No Booking or Credit Card Fee
        </li>
        <li class="flex items-start gap-3 text-sm font-medium">
            <span class="text-[#58C27D]">
                <x-svgs.CheckCicleBrokenSvg />
            </span>Professional Local Guide
        </li>
        <li class="flex items-start gap-3 text-sm font-medium">
            <span class="text-[#58C27D]">
                <x-svgs.CheckCicleBrokenSvg />
            </span>Your Happiness Guaranteed
        </li>
        {{-- @endfor --}}
    </ul>
    <a  href='#availability' class="rounded-lg py-3 w-full px-4 mt-6 lg:uppercase capitalize  inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 group  border-2 text-[rgb(var(--button-font-color))] bg-[rgb(var(--button-bg-color))] border-[rgb(var(--button-border-color))] hover:bg-[rgb(var(--button-hover-bg-color))] hover:text-[rgb(var(--button-hover-font-color))] hover:border-[rgb(var(--button-hover-border-color))] font-medium transition-all   ">
        Choose your date
    </a>
    <x-button-primary-blue type="button" id="trip-inquire"
                           class="rounded-lg py-3 w-full px-4 mt-4 lg:uppercase capitalize ">Inquire Now
    </x-button-primary-blue>
</div>
