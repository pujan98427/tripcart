@props([
    "title" => "Related Tours",
    "trips" => "",
    "seoTripSlug" => "",
    "seoDestinationSlug" => "",
    "currency" => "",
])
@if ($title)
    <h2 class="text-tc_4xl mb-4 overview-title">{{ $title }}</h2>
@endif

<div class="grid sm:grid-cols-2 md:grid-cols-3 gap-5 sm:gap-x-[22px] mt-8">
    @foreach ($trips as $trip)
        <div
            class="bg-white border border-base-30 rounded-3xl transition-all ease-in-out"
        >
            <figure class="relative rounded-3xl z-[2] tour-thumbnail">
                <div class="relative aspect-[4/3] overflow-hidden">
                    @if ($trip->defaultImage)
                        <a
                            href="{{ "/" . $seoTripSlug . "/" . $trip->slug }}"
                            aria-label="link"
                        >
                            <img
                                loading="lazy"
                                src="{{ DIRECTORY_SEPARATOR . $trip->defaultImage->image->full_path }}"
                                class="rounded-t-2xl w-full h-full object-cover"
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
                            class="rounded-t-2xl w-full h-full"
                        />
                    @endif
                    <div
                        class="absolute rotate-45 right-[-3px] bottom-[23px] bg-transparent w-[90px] h-[71px] rounded-full shadow-[27px_0px_0px_-10px_#fff]"
                    ></div>
                </div>
                @if ($trip->defaultPrice && $trip->defaultPrice->crossed_price && $trip->defaultPrice->selling_price)
                    <span
                        class="bg-[#FF754C] absolute text-[12px] top-[32px] font-semibold -right-[7px] text-[rgb(var(--white-color))] text-center inline-block min-w-[83px] px-[8px] py-[4px] rounded-l-[8px] rounded-br-[8px] before:content-[''] before:-top-[4px] before:right-0 before:absolute before:-z-[1] before:block before:w-[8px] before:h-[8px] before:rounded-full before:bg-[#FF754C] before:[filter:brightness(0.8)] tour-badge"
                    >
                        <span>
                            {{ roundOff((($trip->defaultPrice->crossed_price - $trip->defaultPrice->selling_price) * 100) / $trip->defaultPrice->crossed_price)}}% {{ $translations['Off'] }}
                        </span>
                    </span>
                @endif
            </figure>
            <div
                class="px-6 relative z-[2] -mt-4 pt-4 pb-8 rounded-tl-3xl rounded-b-3xl bg-[rgb(var(--white-color))]"
            >
                @if ($trip->tour_label)
                    <div class="absolute -top-3 left-6 z-10 bg-[#FF754C] px-2.5 py-[5px] rounded-full tour-label max-w-[calc(100%-50px)]">
                        <div
                            class="flex items-center gap-1.5 text-center text-[12px] font-semibold text-[rgb(var(--white-color))] leading-3 "
                            >
                            <span class="flex-shrink-0">
                                <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_11779_30)">
                                    <path d="M13.8078 4.62308C13.6425 4.48191 13.4091 4.45216 13.2135 4.54737L10.2209 6.00424L7.4129 2.76669C7.30905 2.64692 7.1583 2.57812 6.99976 2.57812C6.84122 2.57812 6.6905 2.64692 6.58663 2.76669L3.77864 6.00421L0.786031 4.54734C0.590442 4.45216 0.35709 4.48188 0.19166 4.62305C0.0262306 4.76423 -0.0398319 4.99004 0.0234142 5.19812L2.10154 12.0341C2.17157 12.2644 2.384 12.4219 2.62476 12.4219H11.3748C11.6155 12.4219 11.828 12.2644 11.898 12.0341L13.9761 5.19815C14.0394 4.99006 13.9733 4.76426 13.8078 4.62308ZM10.9694 11.3281H3.03008L1.43454 6.07955L3.67733 7.17141C3.90002 7.2798 4.16761 7.22506 4.32984 7.03803L6.99976 3.95967L9.66971 7.03803C9.83192 7.22509 10.0996 7.27977 10.3222 7.17141L12.565 6.07955L10.9694 11.3281Z" fill="white"/>
                                    </g>
                                    <defs>
                                    <clipPath id="clip0_11779_30">
                                    <rect width="14" height="14" fill="currentColor" transform="translate(0 0.5)"/>
                                    </clipPath>
                                    </defs>
                                </svg>
                            </span>
                            <span class="truncate">{{ $trip->tour_label }}</span>
                        </div>
                    </div>
                @endif
                <div class="inline-flex items-center">
                    <x-destinations-comma-separated
                        :showLabel="false"
                        :destinations="$trip->destinations"
                        :seoDestinationSlug="$seoDestinationSlug"
                        :tripId="$trip->id"
                        :showMore="false"
                        :class="'text-tc_sm'"
                        :key="'destinations-' . $trip->destinations"
                    />
                </div>
                <h3 class="text-tc_2xl mt-2 tour-title">
                    <a
                        class="hover:text-[rgb(var(--primary-color-100))]"
                        aria-label="link"
                        href="{{ '/' . $seoTripSlug . '/' . $trip->slug . '/' }}"
                    >
                        {{ $trip->name }}
                    </a>
                </h3>
                <div class="mt-6">
                    <ul
                        class="flex items-center gap-4 flex-wrap [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[#DADADA] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:mr-4"
                    >
                        @if ($trip->duration_value_day || ($trip->type=='single day' && ($trip->hours || $trip->minutes)))
                            <li
                                class="inline-flex text-tc_sm items-center flex-nowrap"
                            >
                                <span
                                    class="inline-flex items-center gap-2 duration"
                                >
                                    <span class="icon">
                                        <svg
                                            fill="none"
                                            height="20"
                                            viewBox="0 0 20 20"
                                            width="20"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <g clip-path="url(#clip0_2255_765)">
                                                <path
                                                    d="M10.0013 5.00008V10.0001L13.3346 11.6667M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675C14.6037 1.66675 18.3346 5.39771 18.3346 10.0001Z"
                                                    stroke="currentcolor"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.67"
                                                />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_2255_765">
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
                                        {{ $trip->duration_value_day > 1 ? $translations['Days'] : $translations['Day'] }}
                                    @endif
                                </span>
                            </li>
                        @endif

                        @if ($trip->defaultPrice && $trip->defaultPrice->max_pax)
                            <li
                                class="inline-flex text-tc_sm items-center flex-nowrap"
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
                                    {{ $trip->defaultPrice->max_pax > 0 ? $translations['People'] : $translations['Person'] }}
                                </span>
                            </li>
                        @endif

                        @if ($trip->difficultyLevel)
                            <li
                                class="inline-flex text-tc_sm items-center flex-nowrap"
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
                            class="inline-flex items-start gap-2 flex-wrap max-w-[210px]"
                        >
                            @if($trip->defaultPrice->crossed_price)
                                <del
                                    class="text-tc_sm text-alert-red crossed-price"
                                >
                                    {{ formatCurrency($trip->defaultPrice->crossed_price) }}
                                    {{-- {{ $currency }}{{ $trip->defaultPrice->crossed_price }} --}}
                                </del>
                            @endif
                            <strong class="text-tc_4xl selling-price">
                                {{ formatCurrency($trip->defaultPrice->selling_price) }}
                                {{-- {{ $currency }}{{ $trip->defaultPrice->selling_price }} --}}
                            </strong>
                        </span>
                    @endif

                    <x-button
                        link="true"
                        href="{{ '/' . $seoTripSlug . '/' . $trip->slug }}"
                        class="whitespace-nowrap inline-block px-6 py-3.5 text-center tour-btn"
                    >
                        {{ $translations['View Details'] }}
                    </x-button>
                </div>
            </div>
        </div>
    @endforeach
</div>
