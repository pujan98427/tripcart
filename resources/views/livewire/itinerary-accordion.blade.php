<div class="" x-data="{ open: enable_switch }" @state-show-all-itineraries.window="open = $event.detail">
    @if ($title)
        <div
            class="flex justify-between items-center itinerary-accordion-toggle gap-4 cursor-pointer transition-all duration-300 ease-in-out"
            @click="open = !open"
        >
            <h3
                class="relative !font-medium text-tc_lg transition-all duration-300 ease-in-out {{ $index === 0 || $index === $total_itineraries - 1 ? "location-icon" : " before:h-[12px] before:w-[12px] before:rounded-full before:transition-all before:duration-300 before:ease-in-out before:bg-base-30 before:-left-[46px] before:absolute before:top-[12px]" }}"
            >
                @if($tripType=='single day')
                    {{ $day ? "$day: " : "" }}
                @else
                    {{ $day ? (is_numeric(trim(strip_tags($day))) ? $translations['Day'].' '.$day.':'  : "$day:") : "" }}
                @endif
                {{ $title }}
            </h3>
            @if($description || $images_count > 0 || $accommodation || $meals->count() > 0)
            <span
                class="text-[rgb(var(--base-color-50))] transition-all duration-300 ease-in-out"
                :class="{ 'rotate-0': open, 'rotate-180': !open }"
            >
                <x-svgs.ChevronDownSvg />
            </span>
            @endif
        </div>
        @if($description || $images_count > 0 || $accommodation || $meals->count() > 0)
            <div class="transition-all ease-in-out itinerary-accordion-content" x-show="open" x-transition:enter="transition ease-out duration-300 transform opacity-0 scale-95"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-300 transform opacity-100 scale-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95" >
                <div class="mt-6 md:pr-8">
                    <div class="space-y-6">
                        <!-- Itinerary Info -->
                        @if (true) 
                            @php
                                $trekInfo = [
                                    [
                                        'title' => 'Trek Distance',
                                        'value' => '6.5km / 4.04 miles'
                                    ],
                                    [
                                        'title' => 'Elevation Gain',
                                        'value' => '850m / 2,789ft'
                                    ],
                                    [
                                        'title' => 'Duration',
                                        'value' => '5-6 hours'
                                    ],
                                    [
                                        'title' => 'Difficulty',
                                        'value' => 'Moderate'
                                    ],
                                    [
                                        'title' => 'Transportation',
                                        'value' => '40/20 minutes'
                                    ],
                                ];
                            @endphp
                            <div class="flex items-center flex-wrap gap-6 divide-x-[1px] divide-[rgb(var(--base-color-30))]">
                                @foreach($trekInfo as $info)
                                <div class="space-y-1 pl-6 first:pl-0">
                                    <x-svgs.EasyIcon />
                                    <div class="space-y-0.5">
                                        <span class="block text-tc_xs leading-6">{{ $info['title'] }}</span>
                                        <span class="block text-tc_sm leading-6 font-bold text-[rgb(var(--primary-color-100))]">{{ $info['value'] }}</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endif
                        <div class="editor-content">
                            <x-editor-description :content="$description" />
                            {{--                            <div id="editorJsItinerary{{$index}}"></div>--}}
                            {{--                            <textarea type="hidden" id="blocksItinerary{{$index}}" class="hidden" name="blocks"--}}
                            {{--                                      hidden>{{ $description }}</textarea>--}}
                        </div>
                        <div>
                            <div class="relative ">
                                <div
                                    class="sm:grid sm:grid-cols-3 max-[640px]:flex max-[640px]:item-center gap-2 max-[640px]:overflow-x-auto sm:overflow-hidden"
                                >
                                    @foreach ($images as $index => $image)
                                        <a
                                            class="relative image-link group max-h-[150px] max-[640px]:min-w-[207px]"
                                            aria-label="link"
                                            data-images="{{ json_encode($galleries->pluck('image')->toArray()) }}"
                                            data-image-detail="{{ json_encode($image) }}"
                                        >
                                            <img
                                                loading="lazy"
                                                class="w-full h-full object-cover cursor-pointer rounded-2xl"
                                                src="{{ $image["image"] }}"
                                                alt="{{ $image["image_title"] }}"
                                                title="{{ $image["image_caption"] }}"
                                                width="{{ $image["image_width"] }}"
                                                height="{{ $image["image_height"] }}"
                                            />
                                            <span
                                                class="absolute top-2/4 left-2/4 group-hover:auto group-hover:scale-100 scale-[0.75] -translate-y-[calc(50%_-_10px)] group-hover:opacity-100 group-hover:visibility-100 -translate-x-2/4 group-hover:-translate-y-2/4 bg-[rgb(var(--white-color))] w-[64px] h-[64px] rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1] custom-transition"
                                            >
                                                    <svg
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                                            stroke="currentcolor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                        </a>
                                    @endforeach
                                </div>
                                @if ($images_count > 3)
                                    <button
                                        class="absolute bottom-4 right-4 shadow-1 bg-[rgb(var(--white-color))] inline-flex text-[rgb(var(--base-color-100))] items-center gap-1 text-tc_xs rounded-2xl px-3 py-2 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))]  gallery-btn"
                                        data-images="{{ json_encode($galleries->pluck("image")->toArray()) }}"
                                        data-image-detail="{{ json_encode($slide_images->first()) }}"
                                        aria-label="Show all photos"

                                    >
                                        <span>+ {{ $images_count - 3 }}</span>
                                        photos
                                    </button>
                                @endif
                            </div>
                        </div>
                        @if ($tripType!='single day' && ($meals->count() > 0 || $accommodation))
                            <div
                                class="bg-[#F8F8F8] space-y-4 border border-[rgb(var(--base-color-30))] px-4 py-5 md:px-8 md:py-6 rounded-3xl mt-6"
                            >
                                @if ($accommodation)
                                    <div
                                        class="flex items-center text-tc_sm gap-4 md:gap-6"
                                    >
                                            <span class="text-[rgb(var(--primary-color-100))]">
                                                <svg
                                                    width="33"
                                                    height="32"
                                                    viewBox="0 0 33 32"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M9.8335 18.6666C12.0468 18.6666 13.8335 16.88 13.8335 14.6666C13.8335 12.4533 12.0468 10.6666 9.8335 10.6666C7.62016 10.6666 5.8335 12.4533 5.8335 14.6666C5.8335 16.88 7.62016 18.6666 9.8335 18.6666ZM9.8335 13.3333C10.5668 13.3333 11.1668 13.9333 11.1668 14.6666C11.1668 15.4 10.5668 16 9.8335 16C9.10016 16 8.50016 15.4 8.50016 14.6666C8.50016 13.9333 9.10016 13.3333 9.8335 13.3333ZM25.8335 9.33329H15.1668V20H4.50016V6.66663H1.8335V26.6666H4.50016V22.6666H28.5002V26.6666H31.1668V14.6666C31.1668 11.72 28.7802 9.33329 25.8335 9.33329ZM28.5002 20H17.8335V12H25.8335C27.3002 12 28.5002 13.2 28.5002 14.6666V20Z"
                                                        fill="currentcolor"
                                                    />
                                                </svg>
                                            </span>
                                        <span>
                                                {{ $accommodation }}
                                            </span>
                                    </div>
                                @endif

                                @if ($meals->count() > 0)
                                    <div
                                        class="flex items-center text-tc_sm gap-4 md:gap-6"
                                    >
                                            <span class="text-[rgb(var(--primary-color-100))]">
                                                <svg
                                                    width="33"
                                                    height="32"
                                                    viewBox="0 0 33 32"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M8.5 3C8.5 2.73478 8.39464 2.48043 8.20711 2.29289C8.01957 2.10536 7.76522 2 7.5 2C7.23478 2 6.98043 2.10536 6.79289 2.29289C6.60536 2.48043 6.5 2.73478 6.5 3V9C6.49976 10.1527 6.89778 11.27 7.62669 12.1629C8.3556 13.0558 9.37064 13.6695 10.5 13.9V29C10.5 29.2652 10.6054 29.5196 10.7929 29.7071C10.9804 29.8946 11.2348 30 11.5 30C11.7652 30 12.0196 29.8946 12.2071 29.7071C12.3946 29.5196 12.5 29.2652 12.5 29V13.9C13.6294 13.6695 14.6444 13.0558 15.3733 12.1629C16.1022 11.27 16.5002 10.1527 16.5 9V3C16.5 2.73478 16.3946 2.48043 16.2071 2.29289C16.0196 2.10536 15.7652 2 15.5 2C15.2348 2 14.9804 2.10536 14.7929 2.29289C14.6054 2.48043 14.5 2.73478 14.5 3V9C14.5003 9.62065 14.3081 10.2261 13.9499 10.733C13.5917 11.2398 13.0852 11.6231 12.5 11.83V3C12.5 2.73478 12.3946 2.48043 12.2071 2.29289C12.0196 2.10536 11.7652 2 11.5 2C11.2348 2 10.9804 2.10536 10.7929 2.29289C10.6054 2.48043 10.5 2.73478 10.5 3V11.83C9.91484 11.6231 9.40826 11.2398 9.05006 10.733C8.69186 10.2261 8.49967 9.62065 8.5 9V3ZM22.5 29V16H19.5C19.2348 16 18.9804 15.8946 18.7929 15.7071C18.6054 15.5196 18.5 15.2652 18.5 15V7C18.5 5.674 19.152 4.434 20.042 3.542C20.934 2.652 22.174 2 23.5 2C23.7652 2 24.0196 2.10536 24.2071 2.29289C24.3946 2.48043 24.5 2.73478 24.5 3V29C24.5 29.2652 24.3946 29.5196 24.2071 29.7071C24.0196 29.8946 23.7652 30 23.5 30C23.2348 30 22.9804 29.8946 22.7929 29.7071C22.6054 29.5196 22.5 29.2652 22.5 29Z"
                                                        fill="currentcolor"
                                                    />
                                                </svg>
                                            </span>
                                        <span class="flex flex-wrap">
                                            Includes standard meals (
                                            @foreach ($meals as $meal)
                                                <span class="whitespace-normal">{{ $meal }}</span>
                                                @if (!$loop->last)
                                                    <span class="inline-block">,&nbsp;</span>
                                                @endif
                                            @endforeach
                                        )
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{--        @if ($activeAccordion)--}}
        {{--        @endif--}}
    @endif

    <style>
        .itineraryAccordion .location-icon::after {
            content: '';
            position: absolute;
            top: 6px;
            width: 20px;
            height: 20px;
            background-color: #ffffff;
            color: rgb(var(--primary-color-100));
            z-index: 1;
            left: -49px;
            -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
            mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            -webkit-mask-size: contain;
            mask-size: contain;
        }

        .itineraryAccordion .location-icon::before {
            content: '';
            position: absolute;
            top: 0;
            width: 32px;
            height: 32px;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 9999px;
            background-color: rgb(var(--primary-color-100));
            background-size: contain;
            z-index: 1;
            left: -55px;
        }

        @media (min-width: 1024px) {
            .itineraryAccordion .location-icon::after {
                top: 2px;
                width: 24px;
                height: 24px;
                left: -51px;
            }

            .itineraryAccordion .location-icon::before {
                top: -10px;
                width: 48px;
                height: 48px;
                left: -63px;
            }
        }
    </style>
</div>

{{--@push("scripts")--}}
{{--    <script>--}}
{{--        push to window.editors if window.editors is defined and is array--}}
{{--        window.editors = window.editors || [];--}}
{{--        window.editors.push({--}}
{{--            editorId: "editorJsItinerary{{$index}}",--}}
{{--            blocksId: "blocksItinerary{{$index}}"--}}
{{--        });--}}
{{--    </script>--}}
{{--@endpush--}}
