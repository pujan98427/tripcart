<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --sectionBackgroundColor: {{ $style_settings && $style_settings[1] && $style_settings[1]->value ? $style_settings[1]->value : "#f2f7fc" }};
        --batchBackgroundColor: {{ $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value : "#FF754C" }};
    }
</style>

@if ($style_settings && $style_settings[7] && $style_settings[7]->value)
    <style>
        {{ $style_settings[7]->value }}
    </style>
@endif
@php
    $animation = $style_settings && $style_settings[3] && $style_settings[3]->value ? $style_settings[3]->value : "none";
    $animationSpeed = $style_settings && $style_settings[4] && $style_settings[4]->value ? $style_settings[4]->value : "slow";
    $animationDelay = $style_settings && $style_settings[5] && $style_settings[5]->value ? floatval($style_settings[5]->value) : 0;
    $cardAnimation = $style_settings && $style_settings[6] && $style_settings[6]->value ? $style_settings[6]->value : "none";
@endphp
<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="m-[var(--section-spacing)] relative tour-package-section tour-package-three"
>
    <div
        class="bg-[var(--sectionBackgroundColor)] mx-5 rounded-[32px] py-6 md:py-24 relative"
    >
        @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->value)
            <h2
                class="text-center text-tc_5xl section-title max-w-[870px] mx-auto px-4 {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
            >
                {{ $layout_settings[0]->value }}
            </h2>
        @endif

        @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
            <p
                class="mt-2 md:mt-4 text-center textarea-content lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto px-4 {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
            >
                {!! nl2br(e($layout_settings[1]->value)) !!}
            </p>
        @endif
        @if (isset($trips) && $trips)
        <div
            class="container-1320 mx-auto flex flex-wrap trip-post-wrapper justify-center gap-5 sm:gap-x-[22px] smd:gap-y-16 mt-8 sm:mt-14"
        >
            @foreach ($trips as $trip)
                <div
                    class="rounded-3xl transition-all ease-in-out sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
                >
                    <figure class="relative rounded-3xl z-[2] tour-thumbnail">
                        <div class="relative overflow-hidden">
                            @if ($trip->defaultImage)
                                <a
                                    href="{{ '/' . $seoTripSlug . '/' . $trip->slug . '/' }}"
                                    aria-label="link"
                                >
                                    <img
                                        loading="lazy"
                                        @if($trip->defaultImage->thumbnail_path)
                                            src="{{asset($trip->defaultImage->thumbnail_path)}}"
                                        @else
                                        src={{ asset($trip->defaultImage->image->full_path) }}
                                        @endif
                                        class="rounded-t-2xl aspect-[4/3] object-cover"
                                        alt="{{ $trip->defaultImage->image->alt_text }}"
                                        width="{{ $trip->defaultImage->image->width }}"
                                        height="{{ $trip->defaultImage->image->height }}"
                                    />
                                </a>
                            @else
                                <img
                                    loading="lazy"
                                    src="/images/blocks/blog/blog-5.jpg"
                                    alt="tour fallback-image"
                                    width="389"
                                    height="292"
                                    class="rounded-t-2xl aspect-[4/3] object-cover w-fit"
                                />
                            @endif
                            <div
                                class="absolute rotate-45 right-[-3px] bottom-[23px] bg-transparent w-[90px] h-[71px] rounded-full shadow-[27px_0px_0px_-10px_#fff]"
                            ></div>
                        </div>
                        @if ($trip->defaultPrice && $trip->defaultPrice->crossed_price && $trip->defaultPrice->selling_price)
                            <span
                                class="bg-[var(--batchBackgroundColor)] absolute text-[12px] top-[32px] font-semibold -right-[7px] text-[rgb(var(--white-color))] text-center inline-block min-w-[83px] px-[8px] py-[4px] rounded-l-[8px] rounded-br-[8px] before:content-[''] before:-top-[4px] before:right-0 before:absolute before:-z-[1] before:block before:w-[8px] before:h-[8px] before:rounded-full before:bg-[var(--batchBackgroundColor)] before:[filter:brightness(0.8)] tour-badge"
                            >
                                <span>{{ roundOff((($trip->defaultPrice->crossed_price - $trip->defaultPrice->selling_price) * 100) / $trip->defaultPrice->crossed_price) }}</span>% {{ $translations['off'] }}
                            </span>
                        @endif

                    </figure>
                    <div
                        class="px-6 relative z-[2] -mt-4 pt-4 pb-8 rounded-tl-3xl rounded-b-3xl bg-[rgb(var(--white-color))]"
                    >
                        @if ($trip->tour_label)
                            <div class="absolute -top-3 left-6 z-10 bg-[var(--batchBackgroundColor)] px-2.5 py-[5px] rounded-full tour-label max-w-[calc(100%-50px)]">
                                <div
                                        class="flex items-center gap-1.5 text-center text-[12px] font-semibold text-[rgb(var(--white-color))] leading-3"
                                    >
                                    <span class="flex-shrink-0">
                                        <x-svgs.CrownSvg />
                                    </span>
                                    <span class="truncate">{{ $trip->tour_label }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="inline-flex items-center">
                            @if ($show_destination_info)
                            <x-destinations-comma-separated
                                :showLabel="false"
                                :destinations="$trip->destinations"
                                :seoDestinationSlug="$seoDestinationSlug"
                                :tripId="$trip->id"
                                :showMore="false"
                                :class="'text-tc_sm'"
                                :translations="$translations"
                                :key="'destinations-' . $trip->destinations"
                            />
                            @endif
                        </div>
                        <h3 class="text-tc_lg mt-2 tour-title">
                            <a
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                aria-label="{{ $trip->name }}"
                                href="{{ '/' . $seoTripSlug . '/' . $trip->slug . '/' }}"
                            >
                                {{ $trip->name }}
                            </a>
                        </h3>
                        <div class="mt-6">
                            <ul
                                class="flex items-center gap-4 flex-wrap [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[#DADADA] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:mr-4"
                            >
                                @if (($trip->type=='multi day' && $trip->duration_value_day) || ($trip->type=='single day' && ($trip->hours || $trip->minutes)))
                                    <li
                                        class="inline-flex text-tc_sm duration items-center flex-nowrap"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 "
                                        >
                                            <span class="icon">
                                                <svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <g
                                                        clip-path="url(#clip0_2255_765)"
                                                    >
                                                        <path
                                                            d="M10.0013 5.00008V10.0001L13.3346 11.6667M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675C14.6037 1.66675 18.3346 5.39771 18.3346 10.0001Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="1.67"
                                                        />
                                                    </g>
                                                    <defs>
                                                        <clipPath
                                                            id="clip0_2255_765"
                                                        >
                                                            <rect
                                                                fill="white"
                                                                height="20"
                                                                width="20"
                                                            />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </span>
                                            @if($trip->type=='single day')
                                                {{ $trip->hours?"$trip->hours hrs":"" }}
                                                {{ $trip->minutes?"$trip->minutes min":"" }}
                                            @else
                                                {{ $trip->duration_value_day }}
                                                {{ $trip->duration_value_day > 1 ? $translations['days'] : $translations['day'] }}
                                            @endif
                                        </span>
                                    </li>
                                @endif

                                @if ($trip->defaultPrice && $trip->defaultPrice->max_pax)
                                    <li
                                        class="inline-flex text-tc_sm price items-center flex-nowrap"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 total-pax"
                                        >
                                            <span class="icon">
                                                <svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M13.3346 2.8898C14.5694 3.50343 15.418 4.77762 15.418 6.25C15.418 7.72238 14.5694 8.99657 13.3346 9.6102M15.0013 13.972C16.2608 14.5419 17.3951 15.4708 18.3346 16.6667M1.66797 16.6667C3.29004 14.6021 5.49228 13.3333 7.91797 13.3333C10.3437 13.3333 12.5459 14.6021 14.168 16.6667M11.668 6.25C11.668 8.32107 9.98904 10 7.91797 10C5.8469 10 4.16797 8.32107 4.16797 6.25C4.16797 4.17893 5.8469 2.5 7.91797 2.5C9.98904 2.5 11.668 4.17893 11.668 6.25Z"
                                                        stroke="currentcolor"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.67"
                                                    />
                                                </svg>
                                            </span>
                                            {{ $trip->defaultPrice->max_pax }}
                                            {{ $trip->defaultPrice->max_pax > 0 ? $translations['people'] : $translations['person'] }}
                                        </span>
                                    </li>
                                @endif

                                @if ($trip->difficultyLevel && $show_difficulty_level)
                                    <li
                                        class="inline-flex text-tc_sm difficulty items-center flex-nowrap"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 difficulty-level"
                                        >
                                            <span class="icon">
                                                <svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001M18.3346 10.0001C18.3346 5.39771 14.6037 1.66675 10.0013 1.66675M18.3346 10.0001H16.2513M1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675M1.66797 10.0001H3.7513M10.0013 1.66675V3.75008M15.9 4.16675L11.2512 8.75008M15.9 15.8988L15.7301 15.7289C15.1536 15.1523 14.8653 14.8641 14.5289 14.658C14.2307 14.4752 13.9055 14.3405 13.5654 14.2589C13.1818 14.1668 12.7741 14.1668 11.9588 14.1668L8.04377 14.1668C7.22847 14.1668 6.82082 14.1668 6.43719 14.2589C6.09707 14.3405 5.77193 14.4752 5.47369 14.658C5.1373 14.8641 4.84905 15.1524 4.27255 15.7289L4.10266 15.8988M4.10266 4.16675L5.5497 5.61379M11.668 10.0001C11.668 10.9206 10.9218 11.6667 10.0013 11.6667C9.08083 11.6667 8.33464 10.9206 8.33464 10.0001C8.33464 9.07961 9.08083 8.33341 10.0013 8.33341C10.9218 8.33341 11.668 9.07961 11.668 10.0001Z"
                                                        stroke="currentcolor"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.67"
                                                    />
                                                </svg>
                                            </span>
                                            {{ $trip->difficultyLevel->title }}
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <div class="border-t border-base-30 my-6"></div>
                        <div class="flex items-center flex-wrap justify-between gap-4">
                            @if ($trip->defaultPrice !== null)
                                <span
                                    class="inline-flex items-start price gap-2 flex-wrap max-w-[210px]"
                                >
                                    @if ($trip->defaultPrice->crossed_price !== null)
                                        <del
                                            class="text-tc_sm text-alert-red crossed-price"
                                        >
                                            {{ formatCurrency($trip->defaultPrice->crossed_price) }}
{{--                                            {{ $currency }}{{ $trip->defaultPrice->crossed_price }}--}}
                                        </del>
                                    @endif

                                    <strong class="text-tc_4xl selling-price">
                                        {{ formatCurrency($trip->defaultPrice->selling_price) }}
{{--                                        {{ $currency }}{{ $trip->defaultPrice->selling_price }}--}}
                                    </strong>
                                </span>
                            @endif

                            <x-button
                                link="true"
                                href="{{ '/' . $seoTripSlug . '/' . $trip->slug . '/' }}"
                                class="inline-block whitespace-nowrap px-6 py-3.5 text-center tour-btn"
                            >
                                {{ $translations['view-details'] }}
                            </x-button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
        @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
        <div class="mt-8 md:mt-14 text-center cta-button-wrapper max-w-[326px] w-full mx-auto">
            @if ($animation != 'none') <div class="{{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}" @if ($animation != 'none') style="--animation-delay: {{ $animationDelay }}ms;" @endif> @endif
                <x-button
                    link="true"
                    href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:'#' }}"
                    outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                    class="py-3.5 px-6 mt-6 inline-block relative w-full overflow-hidden section-btn"
                >
                    {{ $layout_settings[4]->value }}
                </x-button>
                @if ($animation != 'none') </div> @endif
            </div>
            @endif
    </div>
</div>