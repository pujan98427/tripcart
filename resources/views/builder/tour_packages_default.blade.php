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
    class="m-[var(--section-spacing)] relative tour-package-section"
>
    <div
        class="bg-[var(--sectionBackgroundColor)] mx-5 rounded-[32px] py-8 md:py-24 relative"
    >
        <div class=" ">
            @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->value)
                <h2
                    class="text-center section-title text-tc_5xl max-w-[870px] mx-auto px-4 {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                >
                    {{ $layout_settings[0]->value }}
                </h2>
            @endif

            @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
                <p
                    class="mt-2 md:mt-4 lg:text-tc_lg textarea-content section-description text-center font-medium max-w-[870px] mx-auto px-4 {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layout_settings[1]->value)) !!}
                </p>
            @endif
            @if (isset($trips) && $trips)
            <div
                class="container-1320 mx-auto flex flex-wrap trip-post-wrapper justify-center gap-5 sm:gap-[22px] mt-8 sm:mt-14"
            >
                @foreach ($trips as $trip)
                    <div
                        class="bg-[rgba(var(--white-color),1)] sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] w-full shadow-[0px_0px_0px_0px)_rgba(0,_0,_0,_0)] hover:shadow-16 rounded-2xl transition-all ease-in-out {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                        @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
                    >
                        <figure class="relative  tour-thumbnail">
                            <a
                                href="{{ '/' . $seoTripSlug . '/' . $trip->slug . '/' }}"
                                class="block"
                                aria-label="link"
                            >
                                @if ($trip->defaultImage)
                                    <img
                                        loading="lazy"
                                        @if($trip->defaultImage->thumbnail_path)
                                            src="{{asset($trip->defaultImage->thumbnail_path)}}"
                                        @else
                                        src={{ asset($trip->defaultImage->image->full_path) }}
                                        @endif
                                        class="rounded-t-2xl w-full aspect-[4/3] h-full object-cover"
                                        alt="{{ $trip->defaultImage->image->alt_text }}"
                                        width="{{ $trip->defaultImage->image->width }}"
                                        height="{{ $trip->defaultImage->image->height }}"
                                    />
                                @else
                                    <img
                                        loading="lazy"
                                        src="/images/blocks/blog/blog-1.jpg"
                                        alt="tour fallback image"
                                        class="rounded-t-lg w-full aspect-[4/3] h-full fallback-image"
                                        width="389"
                                        height="292"
                                    />
                                @endif
                            </a>
                            @if ($trip->defaultPrice && $trip->defaultPrice->crossed_price && $trip->defaultPrice->selling_price)
                                <div
                                    class="absolute z-[1] h-[90px] w-[90px] overflow-hidden -left-1.5 -top-2 before:-top-0.5 before:right-[2px] before:border-l-transparent before:absolute before:-z-[0] before:content-[''] before:border-[5px] after:bottom-[2px] after:border-l-transparent after:left-[-3px] after:absolute after:-z-[1] after:content-[''] after:border-[5px] after:border-[var(--batchBackgroundColor)] before:border-[var(--batchBackgroundColor)] after:[filter:brightness(0.8)] before:[filter:brightness(0.8)] tour-badge"
                                >
                                    <span
                                        class="bg-[var(--batchBackgroundColor)] text-center absolute text-[12px] font-bold -right-[106px] w-[327px] -rotate-45 top-4 text-[rgb(var(--white-color))] px-[10px] py-[6px]"
                                    >
                                        {{ roundOff((($trip->defaultPrice->crossed_price - $trip->defaultPrice->selling_price) * 100) / $trip->defaultPrice->crossed_price) }}% {{ $translations['Off'] }}
                                    </span>
                                </div>
                            @endif
                            @if ($trip->tour_label)
                                <div class="absolute -top-2.5 right-4 bg-[var(--batchBackgroundColor)] px-2.5 py-[5px] rounded-full tour-label  max-w-[calc(100%-120px)]">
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
                        </figure>
                        <div class="px-6 pt-4 pb-8">
                            <div class="inline-flex items-center">
                                @if ($show_destination_info)
                                <x-destinations-comma-separated
                                    :showLabel="false"
                                    :destinations="$trip->destinations"
                                    :seoDestinationSlug="$seoDestinationSlug"
                                    :tripId="$trip->id"
                                    :class="'text-tc_sm'"
                                    :key="'destinations-' . $trip->destinations"
                                />
                                @endif
                            </div>
                            <h3 class="text-tc_lg mt-2 tour-title">
                                <a
                                    class="hover:text-[rgba(var(--primary-color-100),1)]"
                                    aria-label="{{ $trip->name }}"
                                    href="{{ '/' . $seoTripSlug . '/' . $trip->slug . '/' }}"
                                >
                                    {{ $trip->name }}
                                </a>
                            </h3>
                            <div
                                class="border-t separator border-[rgba(var(--base-color-20),1)] my-4"
                            ></div>
                            <div class="">
                                <ul
                                    class="flex items-center trip-meta flex-wrap gap-4 md:gap-7"
                                >
                                    @if ($trip->defaultPrice)
                                        <li
                                            class="inline-flex items-center price flex-nowrap"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="36"
                                                        viewBox="0 0 36 36"
                                                        width="36"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M12.1654 22.5285C12.1654 24.6762 13.9065 26.4174 16.0543 26.4174H19.6654C21.9666 26.4174 23.832 24.5519 23.832 22.2507C23.832 19.9495 21.9666 18.084 19.6654 18.084H16.332C14.0308 18.084 12.1654 16.2185 12.1654 13.9174C12.1654 11.6162 14.0308 9.75069 16.332 9.75069H19.9431C22.0909 9.75069 23.832 11.4918 23.832 13.6396M17.9987 7.25069V9.75069M17.9987 26.4174V28.9174M34.6654 18.084C34.6654 27.2888 27.2034 34.7507 17.9987 34.7507C8.79395 34.7507 1.33203 27.2888 1.33203 18.084C1.33203 8.87928 8.79395 1.41736 17.9987 1.41736C27.2034 1.41736 34.6654 8.87928 34.6654 18.084Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span>
                                                    @if ($trip->defaultPrice !== null && $trip->defaultPrice->crossed_price)
                                                        <del
                                                            class="text-tc_xs text-alert-red block crossed-price"
                                                        >
                                                        {{ formatCurrency($trip->defaultPrice->crossed_price) }}
                                                            {{-- {{ $currency }}{{ $trip->defaultPrice->crossed_price }} --}}
                                                        </del>
                                                    @endif

                                                    @if ($trip->defaultPrice !== null)
                                                        <strong
                                                            class="text-tc_xl block selling-price"
                                                        >
                                                        {{ formatCurrency($trip->defaultPrice->selling_price) }}
                                                            {{-- {{ $currency }}{{ $trip->defaultPrice->selling_price }} --}}
                                                        </strong>
                                                    @endif
                                                </span>
                                            </span>
                                        </li>
                                    @endif

                                    @if (($trip->type=='multi day' && $trip->duration_value_day) || ($trip->type=='single day' && ($trip->hours || $trip->minutes)))
                                        <li
                                            class="inline-flex items-center duration flex-nowrap"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="35"
                                                        viewBox="0 0 31 35"
                                                        width="31"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M30.5 14.2506H0.5M22.1667 0.917297V7.58396M8.83333 0.917297V7.58396M8.5 34.2506H22.5C25.3003 34.2506 26.7004 34.2506 27.77 33.7057C28.7108 33.2263 29.4757 32.4614 29.955 31.5206C30.5 30.451 30.5 29.0509 30.5 26.2506V12.2506C30.5 9.45037 30.5 8.05024 29.955 6.98068C29.4757 6.03987 28.7108 5.27496 27.77 4.7956C26.7004 4.25063 25.3003 4.25063 22.5 4.25063H8.5C5.69974 4.25063 4.29961 4.25063 3.23005 4.7956C2.28924 5.27496 1.52433 6.03987 1.04497 6.98068C0.5 8.05024 0.5 9.45037 0.5 12.2506V26.2506C0.5 29.0509 0.5 30.451 1.04497 31.5206C1.52433 32.4614 2.28924 33.2263 3.23005 33.7057C4.29961 34.2506 5.69974 34.2506 8.5 34.2506Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span class="duration">
                                                    <span
                                                        class="text-[rgba(var(--base-color-50),1)] text-tc_xs block"
                                                    >
                                                        {{ $translations['Duration'] }}:
                                                    </span>
                                                    @if($trip->type=='single day')
                                                        {{ $trip->hours?"$trip->hours hrs":"" }}
                                                        {{ $trip->minutes?"$trip->minutes min":"" }}
                                                    @else
                                                        {{ $trip->duration_value_day }}
                                                        {{ $trip->duration_value_day > 1 ? $translations['Days'] : $translations['Day'] }}
                                                    @endif
                                                </span>
                                            </span>
                                        </li>
                                    @endif

                                    @if ($trip->difficultyLevel && $show_difficulty_level)
                                        <li
                                            class="inline-flex items-center difficulty flex-nowrap"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="35"
                                                        viewBox="0 0 36 35"
                                                        width="36"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M34.6654 17.584C34.6654 26.7888 27.2034 34.2507 17.9987 34.2507C8.79395 34.2507 1.33203 26.7888 1.33203 17.584M34.6654 17.584C34.6654 8.37928 27.2034 0.917358 17.9987 0.917358M34.6654 17.584H30.4987M1.33203 17.584C1.33203 8.37928 8.79395 0.917358 17.9987 0.917358M1.33203 17.584H5.4987M17.9987 0.917358V5.08402M29.7961 5.91736L20.4985 15.084M29.7961 29.3814L29.4562 29.0416C28.3032 27.8886 27.7267 27.312 27.0539 26.8998C26.4574 26.5342 25.8071 26.2649 25.1269 26.1016C24.3596 25.9174 23.5443 25.9174 21.9137 25.9174L14.0836 25.9174C12.453 25.9174 11.6377 25.9174 10.8705 26.1016C10.1902 26.2649 9.53995 26.5343 8.94347 26.8998C8.2707 27.3121 7.69419 27.8886 6.54119 29.0416L6.20142 29.3814M6.20142 5.91736L9.0955 8.81144M21.332 17.584C21.332 19.425 19.8396 20.9174 17.9987 20.9174C16.1577 20.9174 14.6654 19.425 14.6654 17.584C14.6654 15.7431 16.1577 14.2507 17.9987 14.2507C19.8396 14.2507 21.332 15.7431 21.332 17.584Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span class="difficulty-level">
                                                    <span
                                                        class="text-[rgba(var(--base-color-50),1)] text-tc_xs block"
                                                    >
                                                        {{ $translations['Grade'] }}
                                                    </span>
                                                    {{ $trip->difficultyLevel->title }}
                                                </span>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
            @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
            <div
                class="mt-8 md:mt-14 cta-button-wrapper px-4 text-center max-w-[326px] w-full mx-auto"
            >
              
                    <x-button
                        link="true"
                        href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:'#' }}"
                        outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                        class="py-3.5 px-6 inline-block group relative w-full overflow-hidden  font-medium transition-all section-btn"
                    >
                        {{ $layout_settings[4]->value }}
                    </x-button>
                </div>
                @endif
        </div>
        @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
        <div
            class="mt-8 md:mt-14 cta-button-wrapper px-4 text-center max-w-[326px] w-full mx-auto"
        >
                @if ($animation != 'none') <div class="{{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}" @if ($animation != 'none') style="--animation-delay: {{ $animationDelay }}ms;" @endif> @endif
                    <x-button
                        link="true"
                        href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:'#' }}"
                        outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                        class="py-3.5 px-6 inline-block group relative w-full overflow-hidden  font-medium transition-all section-btn"
                    >
                        {{ $layout_settings[4]->value }}
                    </x-button>
                @if ($animation != 'none') </div> @endif
            </div>
            @endif
    </div>
</div>
