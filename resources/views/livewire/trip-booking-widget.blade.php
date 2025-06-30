<style>
    .price-highlights .cdx-list {
        padding-left: 0;
    }

    .price-highlights :is(ul, ol) li {
        margin-bottom: 8px;
        list-style: none;
        position: relative;
        padding-left: 28px;
    }

    .price-highlights :is(ol, ul) {
        margin-left: 0
    }

    .price-highlights :is(ol, ul) li::before {
        background-color: #58C27D;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='20' height='21' viewBox='0 0 20 21' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_393_3346)'%3E%3Cpath d='M18.3332 10.154V10.9206C18.3321 12.7176 17.7503 14.4662 16.6743 15.9055C15.5983 17.3448 14.0859 18.3977 12.3626 18.9072C10.6394 19.4167 8.79755 19.3555 7.1119 18.7328C5.42624 18.11 3.98705 16.959 3.00897 15.4515C2.03089 13.944 1.56633 12.1607 1.68457 10.3676C1.80281 8.57443 2.49751 6.86756 3.66507 5.50152C4.83263 4.13547 6.41049 3.18344 8.16333 2.78741C9.91616 2.39138 11.7501 2.57257 13.3915 3.30396M18.3332 4.24919L9.99984 12.5909L7.49984 10.0909' stroke='%2358C27D' stroke-width='1.67' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='clip0_393_3346'%3E%3Crect width='20' height='20' fill='white' transform='translate(0 0.915771)'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E%0A");
        mask-image: url("data:image/svg+xml,%3Csvg width='20' height='21' viewBox='0 0 20 21' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_393_3346)'%3E%3Cpath d='M18.3332 10.154V10.9206C18.3321 12.7176 17.7503 14.4662 16.6743 15.9055C15.5983 17.3448 14.0859 18.3977 12.3626 18.9072C10.6394 19.4167 8.79755 19.3555 7.1119 18.7328C5.42624 18.11 3.98705 16.959 3.00897 15.4515C2.03089 13.944 1.56633 12.1607 1.68457 10.3676C1.80281 8.57443 2.49751 6.86756 3.66507 5.50152C4.83263 4.13547 6.41049 3.18344 8.16333 2.78741C9.91616 2.39138 11.7501 2.57257 13.3915 3.30396M18.3332 4.24919L9.99984 12.5909L7.49984 10.0909' stroke='%2358C27D' stroke-width='1.67' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='clip0_393_3346'%3E%3Crect width='20' height='20' fill='white' transform='translate(0 0.915771)'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E%0A");
    }

    .price-highlights :is(ol, ul) li::before {
        -webkit-mask-size: contain;
        mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        width: 20px;
        height: 20px;
        content: '';
        position: absolute;
        top: 0px;
        left: 0;
    }

    .price-highlights .cdx-list__item {
        padding-top: 0;
        padding-bottom: 0;
    }

    .price-highlights .cdx-block {
        padding: 0;
    }
    body.sticky-nav-enabled   .single-activity-booking-widget-header  {
        margin-top: 45px;
    }
</style>
@props([
"pricing" => "",
"currency" => "",
"highlight" => "",
"index" => "",
])
<div class="h-full ">
    {{-- x-data="{ widgetSticky: false }" :class="{ 'sticky top-6': widgetSticky }" --}}
    <div class="booking-widget {{!($rating_value && $review_count) && !$whatsapp_info ? 'sticky top-20' : ''}}">
        <div
            class=" rounded-[32px]  px-6  pb-6 border bg-[rgb(var(--white-color))] relative transition-all duration-300 ease-in-out border-[rgb(var(--base-color-30))] z-[1] shadow-6 {{ !($rating_value && $review_count) && !$whatsapp_info  ? 'sticky top-6' : ''}} {{ ($pricing['starting_price'] > $pricing['discount_price']) ? 'pt-8' : 'pt-6' }}">
            @if ($pricing['discount_percentage'] > 0)
                <div class="  trip-discount-badge absolute h-[150px] w-[150px] overflow-hidden -right-[10px] -top-[10px]
                    before:top-0 before:left-[33px] before:border-t-transparent before:border-r-transparent   before:absolute before:-z-[1] before:content-['']  before:border-[5px] before:border-[#B1492A]
                        after:bottom-[33px] after:border-t-transparent after:border-r-transparent after:right-0 after:absolute after:-z-[1] after:content-['']   after:border-[5px] after:border-[#B1492A] trip-badge
                    ">
                    <span class="bg-[#FF754C] text-center absolute text-[14px] font-bold -left-[25px] w-[255px] rotate-45 top-[30px] text-[rgb(var(--white-color))] px-[10px] py-[4px] transform-gpu backface-visibility-hidden"
                        ">{{ $pricing['discount_percentage'] }}% {{ $translations['Off'] }}</span>
                </div>
            @endif
            @if(isCurrencySwitcherEnabled())
                <livewire:currency-switcher />
            @endif
            <div class="flex gap-x-5 gap-y-3 flex-wrap">
                @foreach($priceCategories as $priceCategory)
                    @if($priceCategory['selling_price'])
                        <div class="trip-price">
                            @if($priceCategory['crossed_price'] > $priceCategory['selling_price'])
                            <span class="text-tc_sm font-semibold mb-1"> {{ $translations['From'] }} <del
                                    class="text-alert-red crossed-price">
                                    {{ formatCurrency($priceCategory['crossed_price']) }}
                                </del></span>
                            @endif
                            <strong class="{{($pricing['starting_price'] > $pricing['discount_price']) ? 'text-tc_2xl' : 'text-tc_4xl' }} text-[rgb(var(--base-color-100))] block discount-price">
                                {{ formatCurrency($priceCategory['selling_price']) }} <span class="text-[rgba(var(--base-color-70),0.4)] align-middle font-normal text-[16px]"> /{{ $priceCategory['label']=='Adult' ? $translations['Adult'] :( $priceCategory['label']=='Child' ? $translations['Child'] : $priceCategory['label']) }}</span>
                            </strong>
                        </div>
                    @endif
                @endforeach
            </div>
            @if ($rating_value && $review_count)
                <a href="#review" class="flex gap-2  group items-center flex-wrap flex-row {{ $pricing['starting_price'] ? 'mt-2' : ''}} ">
                    <span class="relative">
                        <span class="whitespace-nowrap text-base-30 -space-x-[4px]">
                            @for ($i = 0; $i < 5 ; $i++) <span class="inline-block align-middle">
                                <x-svgs.StarSvg />
                        </span>
                        @endfor
                    </span>
                    <span class="absolute top-0 left-0 -space-x-[4px] overflow-hidden whitespace-nowrap text-[#FEC84B]"
                        style="width: {{ ($rating_value/ 5) * 100 }}%;">
                        @for ($i = 0; $i < $rating_value ; $i++) <span class="inline-block align-middle">
                            <x-svgs.StarSvg />
                    </span>
                    @endfor
                    </span>
                    </span>
                    <span class="text-tc_sm text-[rgb(var(--primary-color-100))] leading-[1.2] underline underline-offset-4 group-hover:underline-offset-[6px] hover:underline-offset-[6px] transition-all duration-300 ease-in-out">
                        {{ $review_count }} {{ $review_count > 1 ? $translations['reviews'] : $translations['review'] }}
                    </span>
                </a>
            @endif
            @if(!blank(data_get($highlight, 'blocks.0.data.items')))
                <div
                    class="list-none  price-highlights text-tc_xs font-medium space-y-2 {{ $rating_value && $review_count  ? 'mt-4' : (!$rating_value && !$review_count && $pricing['starting_price'] ? 'mt-6' : '')  }}">
                    {{--
                    <x-editor-description :content="json_encode($highlight)" />--}}
                    <div id="editorJsBookingWidget{{$index}}"></div>
                    <textarea type="hidden" id="blocksBookingWidget{{$index}}" class="hidden" name="blocks"
                        hidden>{{ json_encode($highlight) }}</textarea>
                </div>
            @else
                <ul class="list-none  price-highlight space-y-3 {{ $rating_value && $review_count  ? 'mt-4' : (!$rating_value && !$review_count && $pricing['starting_price'] ? 'mt-6' : '')  }}" >
                    <li class="flex items-start gap-3 text-tc_xs font-medium">
                        <span class="text-[#58C27D]">
                            <x-svgs.CheckCicleBrokenSvg />
                        </span>Best Price Guaranteed
                    </li>
                    <li class="flex items-start gap-3 text-tc_xs font-medium">
                        <span class="text-[#58C27D]">
                            <x-svgs.CheckCicleBrokenSvg />
                        </span>Professional Local Guide
                    </li>
                    <li class="flex items-start gap-3 text-tc_xs font-medium">
                        <span class="text-[#58C27D]">
                            <x-svgs.CheckCicleBrokenSvg />
                        </span>Your Happiness Guaranteed
                    </li>
                </ul>
            @endif
            {{-- @endfor --}}
            </ul>
            @if ($isChooseDateButtonEnabled)
            @if($tripType == 'single day')
                @if(!$show_custom_booking_link)
                    @if($preview)
                        <x-button class=" py-3 w-full choose-date-btn px-4 mt-6  inline-block text-center  whitespace-nowrap max-[1024px]:mt-5">
                            {{ $booking_button_label ?? $translations['Choose your date'] }}
                        </x-button>
                    @else
                        <x-button x-on:click="toggleDate = !toggleDate"
                        class=" py-3 w-full choose-date-btn px-4 mt-6  inline-block text-center  whitespace-nowrap max-[1024px]:mt-5">
                            {{ $booking_button_label ?? $translations['Choose your date'] }}
                        </x-button>
                    @endif
                @else
                    @if ($show_custom_booking_link)
                    <livewire:custom-booking-link
                        :custom_booking_link="$custom_booking_link"
                        :translations="$translations"
                        :show_custom_booking_link="$show_custom_booking_link"
                        parentClass='mt-6 booking-widget-custom-link'
                        anchorClass='w-full'
                    />
                    @endif
                @endif
            @else
            <x-button link="true" href="{{ $packages ? '#packages' : '#availability' }}"
                class=" py-3 w-full choose-date-btn px-4 mt-6  inline-block text-center  whitespace-nowrap max-[1024px]:mt-5">
                    {{ $booking_button_label ?? $translations['Choose your date'] }}
            </x-button>
            @endif
            @endif
            @if($inquiryFormInfo && ($selectedInquiryButton == 'inquiry-form' || is_null($selectedInquiryButton)))
            <x-button type="button" id="ask-qstn-btn" x-on:click="loadRecaptcha(); modal = !modal" outline="true"
                class="py-3 inquire-btn w-full px-4 mt-4  ">
                {{$inquiryFormInfo['button_label']??'Ask a Question'}}
            </x-button>
            @else
            <x-button link="true" href="{{ $buttonLink }}" outline="true" target="{{ $inquiryButtonLinkNewTab ? '_blank' : '_self' }}"
                class=" py-3 w-full inquire-btn choose-date-btn px-4 mt-4  inline-block text-center   ">
                {{$inquiryFormInfo['button_label']??'Ask a Question'}}
            </x-button>
            @endif
        </div>
        @if ($whatsapp_info && $whatsapp_info->sticky)
            <div class="bg-[rgb(var(--white-color))] mt-8 px-6 py-8 rounded-[32px] shadow-6 border border-[rgb(var(--base-color-20))]">
                <div class="grid gap-3 text-center text-[rgb(var(--base-color-100))]">
                    @if ($whatsapp_info->galleryable)
                    <img
                        loading="lazy"
                        src="/{{ $whatsapp_info->galleryable->image->full_path }}"
                        class="block rounded-full h-14 w-14 aspect-square object-cover mx-auto"
                        alt="{{ $whatsapp_info->galleryable?->image?->alt_text ?? 'Whatsapp Profile' }}"
                        width="{{ $whatsapp_info->galleryable->image->width }}"
                        height="{{ $whatsapp_info->galleryable->image->height }}"
                    />
                    @endif
                    @if ($whatsapp_info->name)
                        <span class="text-tc_base font-semibold leading-7">
                            {{ $whatsapp_info->name }}
                        </span>
                    @endif
                    <div class="space-y-1">
                        @if ($whatsapp_info->tagline)
                            <p class="text-tc_sm leading-6 ">
                                {{ $whatsapp_info->tagline }}
                            </p>
                        @endif
                        <a href="{{ $whatsapp_info->whatsapp_link }}" target="_blank" rel="nofollow noopener" class="flex items-center justify-center gap-2 text-tc_2xl font-semibold leading-9 hover:text-[rgb(var(--primary-color-100))] transition-colors">
                        <x-svgs.WhatsappSvg/>
                            {{ $whatsapp_info->number }}
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if ($tripadvisor_reviews || $google_reviews || $trustpilot_reviews || $whatsapp_info)
    @if ($whatsapp_info && !$whatsapp_info->sticky)
    <div class="bg-[rgb(var(--white-color))] mt-8 px-6 py-8 rounded-[32px] shadow-6 border border-[rgb(var(--base-color-20))]">
        <div class="grid gap-3 text-center text-[rgb(var(--base-color-100))]">
            @if ($whatsapp_info->galleryable)
            <img
                loading="lazy"
                src="/{{ $whatsapp_info->galleryable->image->full_path }}"
                class="block rounded-full h-14 w-14 aspect-square object-cover mx-auto"
                width="{{ $whatsapp_info->galleryable->image->width }}"
                height="{{ $whatsapp_info->galleryable->image->height }}"
                alt="{{ $whatsapp_info->galleryable?->image?->alt_text ?? 'Whatsapp Profile' }}"
            />
            @endif
            @if ($whatsapp_info->name)
                <span class="text-tc_base font-semibold leading-7">
                    {{ $whatsapp_info->name }}
                </span>
            @endif
            <div class="space-y-1">
                @if ($whatsapp_info->tagline)
                    <p class="text-tc_sm leading-6 ">
                        {{ $whatsapp_info->tagline }}
                    </p>
                @endif
                <a href="{{ $whatsapp_info->whatsapp_link }}" target="_blank" rel="nofollow noopener" class="flex items-center justify-center gap-2 text-tc_2xl font-semibold leading-9 hover:text-[rgb(var(--primary-color-100))] transition-colors">
                <x-svgs.WhatsappSvg/>
                    {{ $whatsapp_info->number }}
                </a>
            </div>
        </div>
    </div>
    @endif
    <div class="space-y-8 booking-review-widget mt-10">
        @if ($tripadvisor_reviews)
        <div class="flex items-center  gap-4">
            <div
                class="w-16 h-16 flex items-center justify-center rounded-full text-[rgb(var(--base-color-100))] bg-[#34E0A1]">
                <span class="text-tc_2xl font-semibold">
                    {{ $tripadvisor_reviews["average_rating"] }}
                </span>
            </div>
            <div class="">
                <strong class="font-semibold block text-[rgb(var(--base-color-100))]">
                    <x-svgs.TripadvisorFullSvg />
                </strong>
                <div class="flex items-center gap-2">
                    <span class="relative">
                        <span class="whitespace-nowrap -space-x-[2px]">
                            @for ($i = 0; $i < 5; $i++) <span
                                class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"></span>
                        @endfor
                    </span>
                    <span class="absolute top-0 left-0 -space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                        style="width: {{ ($tripadvisor_reviews['average_rating'] / 5) * 100 }}%;">
                        @for ($i = 0; $i < $tripadvisor_reviews['average_rating']; $i++) <span
                            class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"></span>
                    @endfor
                    </span>
                    </span>
                    <span>
                        <a href="#tripadvisor-review"
                            class="text-tc_sm text-[rgb(var(--primary-color-100))] leading-[1.2] underline underline-offset-4 hover:underline-offset-[6px] transition-all duration-300 ease-in-out">
                            {{ $tripadvisor_reviews["review_count"] }}
                            {{ $tripadvisor_reviews["review_count"] > 1 ? $translations['reviews'] : $translations['review'] }}
                        </a>
                    </span>
                </div>
            </div>
        </div>

        @endif
        @if ($google_reviews)

        <div class="flex items-center  gap-4">
            <div class="w-16 h-16 flex items-center justify-center rounded-full bg-[#FBBC05]">
                <span class="text-[rgba(var(--base-color-100))] text-tc_2xl font-semibold">
                    {{ $google_reviews["average_rating"] }}
                </span>
            </div>
            <div class="">
                <strong class="font-semibold block text-[rgb(var(--base-color-100))]">
                    <x-svgs.GoogleFullLogoSvg />
                </strong>
                <div class="flex gap-2 sm:gap-4 items-center flex-wrap flex-row">
                    <span class="relative">
                        <span class="whitespace-nowrap text-base-30 -space-x-[4px]">
                            @for ($i = 0; $i < 5 ; $i++) <span class="inline-block align-middle">
                                <x-svgs.StarSvg />
                        </span>
                        @endfor
                    </span>
                    <span class="absolute top-0 left-0 -space-x-[4px] overflow-hidden whitespace-nowrap text-[#FEC84B]"
                        style="width: {{ ($google_reviews['average_rating'] / 5) * 100 }}%;">
                        @for ($i = 0; $i < $google_reviews['average_rating'] ; $i++) <span
                            class="inline-block align-middle">
                            <x-svgs.StarSvg />
                    </span>
                    @endfor
                    </span>
                    </span>
                    <span>
                        <a href="#google-review"
                            class="text-tc_sm text-[rgb(var(--primary-color-100))] leading-[1.2] underline underline-offset-4 hover:underline-offset-[6px] transition-all duration-300 ease-in-out">
                            {{ $google_reviews["review_count"] }}
                            {{ $google_reviews["review_count"] > 1 ? $translations['reviews'] : $translations['review'] }}
                        </a>
                    </span>
                </div>
            </div>
        </div>

        @endif
        @if ($trustpilot_reviews)

        <div class="flex items-center gap-4">
            <div class="w-16 h-16 flex items-center justify-center rounded-full bg-[#29B062]">
                <span class="text-white text-tc_2xl font-semibold">
                    {{ $trustpilot_reviews["average_rating"] }}
                </span>
            </div>
            <div class="">
                <strong class="font-semibold block text-[rgb(var(--base-color-100))]">
                    <x-svgs.TrustPilotFullSvg />
                </strong>
                <div class="flex items-center flex-wrap gap-2">
                    <span class="relative">
                        <span class="whitespace-nowrap text-base-30">
                            @for ($i = 0; $i < 5; $i++) <span class="inline-block align-middle">
                                <x-svgs.TrustPilotStarSvg />
                        </span>
                        @endfor
                    </span>
                    <span class="absolute top-0 left-0 overflow-hidden whitespace-nowrap text-[#29B062]"
                        style="width: {{ ($trustpilot_reviews['average_rating'] / 5) * 100 }}%;">
                        @for ($i = 0; $i < $trustpilot_reviews['average_rating']; $i++) <span
                            class="inline-block align-middle">
                            <x-svgs.TrustPilotStarSvg />
                    </span>
                    @endfor
                    </span>
                    </span>
                    <a href="#trustpilot-review"
                        class="text-tc_sm text-[rgb(var(--primary-color-100))] leading-[1.2] underline underline-offset-4 hover:underline-offset-[6px] transition-all duration-300 ease-in-out">
                        {{ $trustpilot_reviews["review_count"] }}
                        {{ $trustpilot_reviews["review_count"] > 1 ? $translations['reviews'] : $translations['review'] }}
                    </a>
                </div>
            </div>
        </div>

        @endif

    </div>
    <div class="max-lg:hidden  sticky-point"></div>
    @endif
</div>
@if(!blank($highlight))
@push("scripts")
<script>
    window.editors = window.editors || [];
        window.editors.push({
            editorId: "editorJsBookingWidget{{$index}}",
            blocksId: "blocksBookingWidget{{$index}}"
        });
</script>
@endpush
@endif
@if(($rating_value && $review_count) || $whatsapp_info)
@push("scripts")
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const stickyPoint = document.querySelector('.Booking-widget-container .sticky-point');
    const bookingWidgetContainer = document.querySelector('.Booking-widget-container');
    // const widgetState = bookingWidgetContainer.querySelector('[x-data]');
    if (stickyPoint && bookingWidgetContainer) {
        window.addEventListener('scroll', () => {
            const stickyPointPosition = stickyPoint.getBoundingClientRect().top + window.scrollY;
            const scrollY = window.scrollY;

            // Access and update the Alpine.js state
            if(scrollY > stickyPointPosition){
                // widgetState.setAttribute('x-data', `{ widgetSticky: true }`);
                 document.querySelector('.Booking-widget-container .booking-widget').classList.add('sticky', 'top-20');
            }else{
                // widgetState.setAttribute('x-data', `{ widgetSticky: false }`);
                 document.querySelector('.Booking-widget-container .booking-widget').classList.remove('sticky', 'top-20');
            }

        });
    }
});
</script>
@endpush
@endif
