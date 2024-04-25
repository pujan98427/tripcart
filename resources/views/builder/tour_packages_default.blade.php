@php
    $index=2;
@endphp


    <div id="userBlockLayout-{{$index}}" class="m-[var(--section-spacing)] relative tour-package-section">
        <style>
            #userBlockLayout-{{$index}}.tour-package-section{
                      --sectionBackgroundColor: {{ $style_settings && $style_settings[1] && $style_settings[1]->value ? $style_settings[1]->value:'#f2f7fc' }};
                      --batchBackgroundColor:{{ $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value:'#FF754C' }};
              }
          </style>
        <div
            class=" bg-[var(--sectionBackgroundColor)] mx-5 rounded-[32px] py-6 md:py-24 relative"
        >
            <div
                class=" "
            >
                <h2 class="text-center text-6xl">
                    {{ $layout_settings && $layout_settings[0] && $layout_settings[0]->value?$layout_settings[0]->value:"Most Popular Packages" }}
                </h2>
                <p
                    class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-[rgba(var(--base-color-60),1)] "
                >
                    {{ $layout_settings && $layout_settings[1] && $layout_settings[1]->value?$layout_settings[1]->value:"Keep calm and travel" }}
                </p>
                    <div
                        class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
                    >
                    @foreach($trips as $trip)
                        <div class="bg-[rgba(var(--white-color),1)] shadow-[0px_0px_0px_0px)_rgba(0,_0,_0,_0)] hover:shadow-16 rounded-2xl transition-all ease-in-out">
                            <figure class="relative">
                                @if ($trip->defaultImage)
                                <a href="{{ ' /' . $seoTripSlug . '/' . $trip->slug }}" class="block ">
                                    <img
    
                                    src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $trip->user_id . '-gallery' . DIRECTORY_SEPARATOR . $trip->defaultImage->image->image) }}"
                                    class="rounded-t-2xl aspect-video object-cover" alt="" srcset="">
                                </a>
    
                                @else
                                <div class="rounded-t-lg bg-[rgba(var(--primary-color-20),1)] aspect-video">
    
                                </div>
    
    
                                @endif
                                @if ($trip->defaultPrice && $trip->defaultPrice->crossed_price && $trip->defaultPrice->selling_price)
                                    <div
                                        class="absolute z-[1] h-[90px] w-[90px] overflow-hidden -left-1.5 -top-2 before:-top-0.5 before:right-[5px] before:border-b-transparent before:border-l-transparent before:absolute before:-z-[0] before:content-[''] before:border-[5px]  after:bottom-0 after:border-b-transparent after:border-l-transparent after:left-[-3px] after:absolute after:-z-[1] after:content-[''] after:border-[5px]
                                        after:[border-image:linear-gradient(to_right,_rgba(0,0,0,0.6)_-169%,var(--batchBackgroundColor)_100%)]
                                        before:[border-image:linear-gradient(to_right,_rgba(0,0,0,0.6)_-169%,var(--batchBackgroundColor)_100%)]
                                        "
                                    >
                                        <span
                                            class="bg-[var(--batchBackgroundColor)] text-center absolute text-xs font-bold -right-[106px] w-[327px] -rotate-45 top-4 text-[rgb(var(--white-color))] px-2.5 py-1.5"
                                            >{{ ceil (($trip->defaultPrice->crossed_price-$trip->defaultPrice->selling_price)*100 /$trip->defaultPrice->crossed_price)}}% OFF</span
                                        >
                                    </div>
                                @endif
                            </figure>
                            <div class="px-6 pt-4 pb-8">
                                <div class="text-base-80 inline-flex items-center">
                                    <x-destinations-comma-separated
                                        :showLabel="false"
                                        :destinations="$trip->destinations"
                                        :seoDestinationSlug="$seoDestinationSlug"
                                        :tripId="$trip->id"
                                        :showMore="false"
                                        :key="'destinations-' . $trip->destinations" />
                                </div>
                                <h2 class="text-xl mt-2">
                                    <a class="hover:text-[rgba(var(--primary-color-100),1)]" href="{{ ' /' . $seoTripSlug . '/' . $trip->slug }}">{{ $trip->name }}</a>
                                </h2>
                                <div class="border-t border-[rgba(var(--base-color-20),1)] my-4"></div>
                                <div class="">
                                    <ul
                                        class="flex items-center  flex-wrap gap-4 md:gap-7 "
                                    >
                                        @if ($trip->defaultPrice)
                                            <li class="inline-flex items-center flex-nowrap">
                                                <span class="inline-flex items-center gap-2">
                                                    <span>
                                                        <svg
                                                            fill="none"
                                                            height="36"
                                                            viewBox="0 0 36 36"
                                                            width="36"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                        >
                                                            <path
                                                                d="M12.1654 22.5285C12.1654 24.6762 13.9065 26.4174 16.0543 26.4174H19.6654C21.9666 26.4174 23.832 24.5519 23.832 22.2507C23.832 19.9495 21.9666 18.084 19.6654 18.084H16.332C14.0308 18.084 12.1654 16.2185 12.1654 13.9174C12.1654 11.6162 14.0308 9.75069 16.332 9.75069H19.9431C22.0909 9.75069 23.832 11.4918 23.832 13.6396M17.9987 7.25069V9.75069M17.9987 26.4174V28.9174M34.6654 18.084C34.6654 27.2888 27.2034 34.7507 17.9987 34.7507C8.79395 34.7507 1.33203 27.2888 1.33203 18.084C1.33203 8.87928 8.79395 1.41736 17.9987 1.41736C27.2034 1.41736 34.6654 8.87928 34.6654 18.084Z"
                                                                stroke="#2A85FF"
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                            />
                                                        </svg>
                                                    </span>
                                                    <span>
                                                        @if ($trip->defaultPrice !== null)
                                                            <del class="text-alert-red block">{{ $currency }}{{ $trip->defaultPrice->crossed_price }}</del>
                                                        @endif
                                                        @if ($trip->defaultPrice !== null)
                                                            <strong class="text-2xl block">{{ $currency }}{{ $trip->defaultPrice->selling_price }}</strong>
                                                        @endif
                                                    </span>
                                                </span>
                                            </li>
                                        @endif
                                        @if ($trip->duration_value_day)
                                            <li class="inline-flex items-center flex-nowrap">
                                                <span
                                                    class="inline-flex items-center gap-2 text-lg"
                                                >
                                                    <span>
                                                        <svg
                                                            fill="none"
                                                            height="35"
                                                            viewBox="0 0 31 35"
                                                            width="31"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                        >
                                                            <path
                                                                d="M30.5 14.2506H0.5M22.1667 0.917297V7.58396M8.83333 0.917297V7.58396M8.5 34.2506H22.5C25.3003 34.2506 26.7004 34.2506 27.77 33.7057C28.7108 33.2263 29.4757 32.4614 29.955 31.5206C30.5 30.451 30.5 29.0509 30.5 26.2506V12.2506C30.5 9.45037 30.5 8.05024 29.955 6.98068C29.4757 6.03987 28.7108 5.27496 27.77 4.7956C26.7004 4.25063 25.3003 4.25063 22.5 4.25063H8.5C5.69974 4.25063 4.29961 4.25063 3.23005 4.7956C2.28924 5.27496 1.52433 6.03987 1.04497 6.98068C0.5 8.05024 0.5 9.45037 0.5 12.2506V26.2506C0.5 29.0509 0.5 30.451 1.04497 31.5206C1.52433 32.4614 2.28924 33.2263 3.23005 33.7057C4.29961 34.2506 5.69974 34.2506 8.5 34.2506Z"
                                                                stroke="#2A85FF"
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                            />
                                                        </svg>
                                                    </span>
                                                    <span>
                                                        <span
                                                            class="text-[rgba(var(--base-color-50),1)] text-xs block"
                                                        >
                                                            Duration
                                                        </span>
                                                        {{ $trip->duration_value_day }} {{ $trip->duration_type }}{{ $trip->duration_value_day > 1 ? 's' : '' }}
                                                    </span>
                                                </span>
                                            </li>
                                        @endif
                                        @if ($trip->difficultyLevel)
                                            <li class="inline-flex items-center flex-nowrap">
                                                <span
                                                    class="inline-flex items-center gap-2 text-lg"
                                                >
                                                    <span>
                                                        <svg
                                                            fill="none"
                                                            height="35"
                                                            viewBox="0 0 36 35"
                                                            width="36"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                        >
                                                            <path
                                                                d="M34.6654 17.584C34.6654 26.7888 27.2034 34.2507 17.9987 34.2507C8.79395 34.2507 1.33203 26.7888 1.33203 17.584M34.6654 17.584C34.6654 8.37928 27.2034 0.917358 17.9987 0.917358M34.6654 17.584H30.4987M1.33203 17.584C1.33203 8.37928 8.79395 0.917358 17.9987 0.917358M1.33203 17.584H5.4987M17.9987 0.917358V5.08402M29.7961 5.91736L20.4985 15.084M29.7961 29.3814L29.4562 29.0416C28.3032 27.8886 27.7267 27.312 27.0539 26.8998C26.4574 26.5342 25.8071 26.2649 25.1269 26.1016C24.3596 25.9174 23.5443 25.9174 21.9137 25.9174L14.0836 25.9174C12.453 25.9174 11.6377 25.9174 10.8705 26.1016C10.1902 26.2649 9.53995 26.5343 8.94347 26.8998C8.2707 27.3121 7.69419 27.8886 6.54119 29.0416L6.20142 29.3814M6.20142 5.91736L9.0955 8.81144M21.332 17.584C21.332 19.425 19.8396 20.9174 17.9987 20.9174C16.1577 20.9174 14.6654 19.425 14.6654 17.584C14.6654 15.7431 16.1577 14.2507 17.9987 14.2507C19.8396 14.2507 21.332 15.7431 21.332 17.584Z"
                                                                stroke="#2A85FF"
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                            />
                                                        </svg>
                                                    </span>
                                                    <span>
                                                        <span
                                                            class="text-[rgba(var(--base-color-50),1)] text-xs block"
                                                        >
                                                            Grade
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
            </div>
            <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
                <a
                    class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6
                    {{ $style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value=='filled'?'text-[rgba(var(--white-color),1)] bg-gradient-custom':'border-2 text-[rgba(var(--primary-color-100),1)] border-[rgba(var(--primary-color-100),1)] hover:bg-[rgba(var(--primary-color-100),1)] hover:text-[rgba(var(--white-color),1)] hover:border-[rgba(var(--primary-color-100),1)]' }}"
                    href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:'#' }}"
                >
                    {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value?$layout_settings[4]->value:"View All Packages" }}
                </a
                >
            </div>
        </div>
    </div>

