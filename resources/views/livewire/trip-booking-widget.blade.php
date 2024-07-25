<style>
    .price-highlights ol,
    .price-highlights ul{
       list-style: none;
   }
    .price-highlights .cdx-list{
         padding-left: 0;
    }
   .price-highlights :is(ul,ol) li{
       margin-bottom: 8px;
   }
   .price-highlights ol,
   .price-highlights ul{
       margin-left: 0
   }
   .price-highlights ol li,
   .price-highlights ul li{
       position: relative;
       padding-left:28px;
    }
    .price-highlights  ol li::before,
    .price-highlights  ul li::before{
       background-color: #58C27D;
       -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='20' height='21' viewBox='0 0 20 21' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_393_3346)'%3E%3Cpath d='M18.3332 10.154V10.9206C18.3321 12.7176 17.7503 14.4662 16.6743 15.9055C15.5983 17.3448 14.0859 18.3977 12.3626 18.9072C10.6394 19.4167 8.79755 19.3555 7.1119 18.7328C5.42624 18.11 3.98705 16.959 3.00897 15.4515C2.03089 13.944 1.56633 12.1607 1.68457 10.3676C1.80281 8.57443 2.49751 6.86756 3.66507 5.50152C4.83263 4.13547 6.41049 3.18344 8.16333 2.78741C9.91616 2.39138 11.7501 2.57257 13.3915 3.30396M18.3332 4.24919L9.99984 12.5909L7.49984 10.0909' stroke='%2358C27D' stroke-width='1.67' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='clip0_393_3346'%3E%3Crect width='20' height='20' fill='white' transform='translate(0 0.915771)'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E%0A");
       mask-image: url("data:image/svg+xml,%3Csvg width='20' height='21' viewBox='0 0 20 21' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_393_3346)'%3E%3Cpath d='M18.3332 10.154V10.9206C18.3321 12.7176 17.7503 14.4662 16.6743 15.9055C15.5983 17.3448 14.0859 18.3977 12.3626 18.9072C10.6394 19.4167 8.79755 19.3555 7.1119 18.7328C5.42624 18.11 3.98705 16.959 3.00897 15.4515C2.03089 13.944 1.56633 12.1607 1.68457 10.3676C1.80281 8.57443 2.49751 6.86756 3.66507 5.50152C4.83263 4.13547 6.41049 3.18344 8.16333 2.78741C9.91616 2.39138 11.7501 2.57257 13.3915 3.30396M18.3332 4.24919L9.99984 12.5909L7.49984 10.0909' stroke='%2358C27D' stroke-width='1.67' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='clip0_393_3346'%3E%3Crect width='20' height='20' fill='white' transform='translate(0 0.915771)'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E%0A");
    }
    .price-highlights ol li::before,
    .price-highlights ul li::before{
       -webkit-mask-size:contain;
       mask-size:contain;
       -webkit-mask-repeat:no-repeat;
       mask-repeat:no-repeat;
       width: 20px;
       height: 20px;
       content: '';
       position: absolute;
       top:4px;
       left: 0;
   }
    .price-highlights .cdx-list__item{
        padding-top:0;
        padding-bottom:0;
    }
</style>
@props([
    "pricing" => "",
    "currency" => "",
    "highlight" => "",
    "index" => "",
])
<div class=" rounded-[32px] px-6 py-8 border bg-[rgb(var(--white-color))]  border-[rgb(var(--base-color-20))] z-[1] shadow-6  relative top-3 booking-widget">
    @if ($pricing['discount_percentage']>0)
        <div class="  trip-discount-badge absolute h-[150px] w-[150px] overflow-hidden -right-2.5 -top-2.5
        before:top-0 before:left-[36px] before:border-t-transparent before:border-r-transparent   before:absolute before:-z-[1] before:content-['']  before:border-[5px] before:border-[#B1492A]
            after:bottom-[36px] after:border-t-transparent after:border-r-transparent after:right-0 after:absolute after:-z-[1] after:content-['']   after:border-[5px] after:border-[#B1492A] trip-badge
        ">
            <span class="bg-[#FF754C] text-center absolute text-[12px] font-bold  -left-[25px] w-[255px] rotate-45 top-[30px] text-[rgb(var(--white-color))] px-[10px] py-[6px]
            ">{{ $pricing['discount_percentage'] }}% OFF</span>
        </div>
    @endif
    @if($pricing['starting_price'])
        <div class="trip-price">
            <span class="text-xl font-semibold mb-1"> From <del
                    class="text-[rgba(var(--base-color-70),0.4)] crossed-price">{{$currency}}{{$pricing['starting_price']}}</del></span>
                <strong class="text-5xl block discount-price">{{$currency}}{{$pricing['discount_price']}}</strong>
        </div>
    @endif
        @if(!blank($highlight))
            <div class="list-none  price-highlights space-y-2 {{$pricing['starting_price'] ? 'mt-6' : ''  }}">
{{--                <x-editor-description :content="json_encode($highlight)" />--}}
                <div id="editorJsBookingWidget{{$index}}"></div>
                <textarea type="hidden" id="blocksBookingWidget{{$index}}" class="hidden" name="blocks"
                          hidden>{{ json_encode($highlight) }}</textarea>
            </div>
        @else
        <ul class="list-none  price-highlight space-y-2 {{$pricing['starting_price'] ? 'mt-6' : ''  }} ">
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
        </ul>
        @endif
        {{-- @endfor --}}
</ul>
    @if ($isChooseDateButtonEnabled)
        <x-button link="true" href="#availability" class=" py-3 w-full choose-date-btn px-4 mt-6 lg:uppercase inline-block text-center capitalize whitespace-nowrap max-[1024px]:mt-5">
            Choose your date
        </x-button>
    @endif
    @if($inquiryFormInfo)
    <x-button type="button"  outline="true"   class="py-3 inquire-btn w-full px-4 mt-4 lg:uppercase capitalize">
        {{$inquiryFormInfo['button_label']??'Inquire Now'}}
    </x-button>
    @endif
</div>
@if(!blank($highlight))
@push("scripts")
    <script>
        {{--        push to window.editors if window.editors is defined and is array--}}
            window.editors = window.editors || [];
            window.editors.push({
                editorId: "editorJsBookingWidget{{$index}}",
                blocksId: "blocksBookingWidget{{$index}}"
            });
    </script>
@endpush
@endif