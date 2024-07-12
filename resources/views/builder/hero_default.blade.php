<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --headingFontSize: {{ $style_settings && $style_settings[1] && $style_settings[1]->options ? $style_settings[1]->options->title->value . "px" : "64px" }};
        --descriptionFontSize: {{ $style_settings && $style_settings[1] && $style_settings[1]->options ? $style_settings[1]->options->description->value . "px" : "24px" }};
    }
    [id='userBlockLayout-{{ $componentIndex }}'][alignment='left']
        .hero-alignment {
        text-align: left;
    }
    [id='userBlockLayout-{{ $componentIndex }}'][alignment='center']
        .hero-alignment {
        text-align: center;
        margin: 0 auto;
    }
    [id='userBlockLayout-{{ $componentIndex }}'][alignment='right']
        .hero-alignment {
        text-align: right;
        margin-left: auto;
    }
    [id='userBlockLayout-{{ $componentIndex }}'] iframe {
        width: 100%;
        height: 100%;
    }
</style>
@if ($style_settings && $style_settings[2] && $style_settings[2]->value)
    <style>
        {{ $style_settings[2]->value }}
    </style>
@endif

<section
    id="userBlockLayout-{{ $componentIndex }}"
    aria-labelledby="hero-section"
    class="mx-auto relative hero-section"
    alignment="{{ $style_settings && $style_settings[0] && $style_settings[0]->value ? $style_settings[0]->value : "left" }}"
>
    <div class="relative overflow-hidden">
        <div class="absolute inset-0">
            @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->value == "video")
                @if ($layout_settings[0]->options->video->value)
                    <div
                        class="h-full w-full object-cover object-center hero-video-wrapper"
                    >
                        @php
                            $iframe = $layout_settings[0]->options->video->value;
                            $explode_string = explode("src", $iframe);
                            $get_source = explode('"', $explode_string[1]);
                            $src = $get_source[1];

                            // Check if the src contains 'youtube' or 'vimeo'
                            if (strpos($src, "youtube") !== false) {
                                $videoId = explode("/", parse_url($src, PHP_URL_PATH))[2];
                                $src = strpos($src, "?") !== false ? "$src&mute=1&autoplay=1&loop=1&playlist=$videoId" : "$src?mute=1&autoplay=1&loop=1&playlist=$videoId";
                            } elseif (strpos($src, "vimeo") !== false) {
                                $src = strpos($src, "?") !== false ? "$src&autoplay=true&loop=true&muted=true" : "$src?autoplay=true&loop=true&muted=true";
                            }
                            $final_iframe = $explode_string[0] . 'src="' . $src . '"';

                            // Concat the remaining text to video
                            for ($i = 2; $i < count($get_source); $i++) {
                                $final_iframe .= $get_source[$i];
                            }
                        @endphp

                        {!! $final_iframe !!}
                    </div>
                @else
                    <div
                        class="h-full hero-image-wrapper w-full object-cover object-center"
                    >
                        <img
                            src="/images/static/hero_bg.jpg"
                            alt="excurlo static hero banner image"
                            class="object-cover w-full h-full mx-auto"
                        />
                    </div>
                @endif
            @elseif ($layout_settings && $layout_settings[0] && $layout_settings[0]->value == "image")
                @if ($layout_settings[0]->options->image->value)
                    <img
                        src="{{ $layout_settings[0]->options->image->value->path }}"
                        alt="{{ $layout_settings[0]->options->image->value->alt_text }}"
                        class="object-cover w-full h-full mx-auto"
                    />
                @else
                    <img
                        src="/images/static/hero_bg.jpg"
                        alt="excurlo static hero banner image"
                        class="object-cover w-full h-full mx-auto"
                    />
                @endif
            @else
                <img
                    src="/images/static/hero_bg.jpg"
                    alt="excurlo static hero banner image"
                    class="object-cover w-full h-full mx-auto"
                />
            @endif
        </div>
        @php
            $textAlignment = $style_settings && $style_settings[0] && $style_settings[0]->value ? $style_settings[0]->value : "left";
            $overlay = $layout_settings[0] && $layout_settings[0]->options->image && $layout_settings[0]->options->image->opacity ? $layout_settings[0]->options->image->opacity : "80";
            $imageOverlay = 0.8;
            if ($textAlignment === "left") {
                $imageOverlay = "linear-gradient(90deg, rgba(0,0,0,calc($overlay/100)) 0%, rgba(0,0,0,0) 69.03%)";
            } elseif ($textAlignment === "center") {
                $imageOverlay = "rgba(0,0,0,calc($overlay/100))";
            } elseif ($textAlignment === "right") {
                $imageOverlay = "linear-gradient(270deg, rgba(0,0,0,calc($overlay/100)) 0%, rgba(0,0,0,0) 69.03%)";
            } else {
                $imageOverlay = "linear-gradient(90deg, rgba(0,0,0,calc($overlay/100)) 0%, rgba(0,0,0,0) 69.03%)";
            }
        @endphp

        <div
            class="relative bg-overlay"
            style="
                background-color: {{ $layout_settings[0]->value == "image" ? $imageOverlay : "" }};
            "
        >
            <div
                class="relative container-1320 mx-auto py-[100px] md:pt-[170px] md:pb-[276px]"
            >
                <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                <div class="relative max-w-[634px] hero-alignment" style="">
                    @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
                        <h2
                            class="text-white title text-[clamp(32px,5vw,_var(--headingFontSize))] font-bold md:leading-[1.3]"
                        >
                            {{ $layout_settings[1]->value }}
                        </h2>
                    @endif

                    @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value)
                        <p
                            class="description text-[clamp(16px,5vw,_var(--descriptionFontSize))] mt-6 text-white"
                        >
                            {{ $layout_settings[2]->value }}
                        </p>
                    @endif

                    @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                        <x-button
                            link="true"
                            href="{{$layout_settings && $layout_settings[4] && $layout_settings[4]->value?$layout_settings[4]->value:'#'}}"
                            outline="true"
                            class="inline-block px-10 outline-btn py-3.5 mt-8 [&:not(:hover)]:!text-[rgb(var(--base-color-80))] font-semibold !border-none"
                        >
                            {{ $layout_settings[3]->value }}
                        </x-button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($layout_settings && $layout_settings[5] && $layout_settings[5]->value)
        <div class="-mt-[46px] px-4 relative trip-search">
            <div
                class="shadow-15 bg-white max-w-[1098px] mx-auto md:flex md:items-center p-4 rounded-2xl"
            >
                <div
                    class="flex search-item items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30"
                >
                    <span class="inline-block pr-2">
                        <svg
                            fill="none"
                            height="20"
                            viewBox="0 0 20 20"
                            width="20"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M2.84422 8.95373C2.3481 8.7608 2.10004 8.66433 2.02761 8.52533C1.96483 8.40483 1.96475 8.26129 2.02739 8.14071C2.09965 8.00163 2.34759 7.90486 2.84349 7.71134L16.9166 2.21939C17.3643 2.0447 17.5881 1.95736 17.7311 2.00514C17.8553 2.04663 17.9528 2.1441 17.9943 2.26831C18.0421 2.41133 17.9547 2.63516 17.78 3.08281L12.2881 17.1559C12.0946 17.6518 11.9978 17.8998 11.8587 17.972C11.7381 18.0347 11.5946 18.0346 11.4741 17.9718C11.3351 17.8994 11.2386 17.6513 11.0457 17.1552L8.85559 11.5235C8.81643 11.4228 8.79685 11.3725 8.7666 11.3301C8.7398 11.2925 8.70693 11.2596 8.66935 11.2328C8.62695 11.2026 8.5766 11.183 8.47589 11.1438L2.84422 8.95373Z"
                                stroke="currentcolor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.67"
                            />
                        </svg>
                    </span>
                    <div
                        x-data="{
                            open: false,
                            selected: 'Destinations',
                            toggle() {
                                if (this.open) {
                                    return this.close()
                                }

                                this.$refs.button.focus()

                                this.open = true
                            },
                            close(focusAfter) {
                                if (! this.open) return

                                this.open = false

                                focusAfter && focusAfter.focus()
                            },
                            select(option, value) {
                                this.selected = option
                                this.close()
                                const event = { target: { value: value } }
                                setDestination(event)
                            },
                        }"
                        x-on:keydown.escape.prevent.stop="close($refs.button)"
                        x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                        x-id="['destination-button']"
                        class="relative w-full"
                    >
                        <!-- Button and rest of the component... -->
                        <button
                            x-ref="button"
                            x-on:click="toggle()"
                            :aria-expanded="open.toString()"
                            :aria-controls="$id('destination-button')"
                            type="button"
                            class="flex items-center justify-between font-normal gap-2 bg-white py-2.5 w-full"
                        >
                            <span x-text="selected"></span>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-gray-400"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>
                        <!-- Panel -->
                        <ul
                            x-ref="panel"
                            x-show="open"
                            x-transition.origin.top.left
                            x-on:click.outside="close($refs.button)"
                            :id="$id('destination-button')"
                            style="display: none"
                            class="absolute left-0 mt-2 list-none w-full rounded bg-white shadow-md z-[999]"
                        >
                            {{-- <option disabled selected>Activities</option> --}}
                            @foreach ($userDestinations as $destinations)
                                @foreach ($destinations as $destination)
                                    <li
                                        x-on:click="select('{{ $destination["name"] }}', '{{ $destination["slug"] }}')"
                                        class="w-full first-of-type:rounded-t-md cursor-pointer last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                                    >
                                        @if ($destination["parent_id"])
                                            -{{ $destination["name"] }}
                                        @else
                                            {{ $destination["name"] }}
                                        @endif
                                    </li>
                                @endforeach
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div
                    class="flex items-center search-item flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30"
                >
                    <span class="inline-block pr-2">
                        <svg
                            fill="none"
                            height="19"
                            viewBox="0 0 13 19"
                            width="13"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M6.08398 11.5L4.72982 17.5C4.68815 17.6944 4.58732 17.8542 4.42732 17.9792C4.26732 18.1042 4.08343 18.1667 3.87565 18.1667C3.59787 18.1667 3.37565 18.0625 3.20898 17.8542C3.04232 17.6458 2.98676 17.4097 3.04232 17.1458L5.39648 5.20833C5.47982 4.80555 5.66732 4.50333 5.95898 4.30167C6.25065 4.1 6.55621 3.99944 6.87565 4C7.1951 4 7.49037 4.06944 7.76148 4.20833C8.03259 4.34722 8.25121 4.55556 8.41732 4.83333L9.25065 6.16667C9.50065 6.56944 9.82371 6.93389 10.2198 7.26C10.6159 7.58611 11.0707 7.82583 11.584 7.97917V7.125C11.584 6.94444 11.6431 6.79528 11.7615 6.6775C11.8798 6.55972 12.029 6.50056 12.209 6.5C12.3895 6.5 12.539 6.55917 12.6573 6.6775C12.7757 6.79583 12.8345 6.945 12.834 7.125V17.5417C12.834 17.7222 12.7748 17.8717 12.6565 17.99C12.5381 18.1083 12.389 18.1672 12.209 18.1667C12.0284 18.1667 11.8793 18.1075 11.7615 17.9892C11.6437 17.8708 11.5845 17.7217 11.584 17.5417V9.70833C10.9173 9.55556 10.2993 9.3125 9.72982 8.97917C9.16037 8.64583 8.66732 8.23611 8.25065 7.75L7.75065 10.25L9.25065 11.6667C9.33398 11.75 9.39648 11.8439 9.43815 11.9483C9.47982 12.0528 9.50065 12.1603 9.50065 12.2708V17.3333C9.50065 17.5694 9.42065 17.7675 9.26065 17.9275C9.10065 18.0875 8.90287 18.1672 8.66732 18.1667C8.43121 18.1667 8.23343 18.0867 8.07398 17.9267C7.91454 17.7667 7.83454 17.5689 7.83398 17.3333V13.1667L6.08398 11.5ZM2.37565 9.79167L1.41732 9.60417C1.1951 9.5625 1.02148 9.44778 0.896484 9.26C0.771484 9.07222 0.729818 8.86055 0.771484 8.625L1.39648 5.35417C1.47982 4.88194 1.72982 4.52444 2.14648 4.28167C2.56315 4.03889 3.01454 3.96583 3.50065 4.0625C3.73676 4.10417 3.91398 4.21889 4.03232 4.40667C4.15065 4.59444 4.18871 4.80611 4.14648 5.04167L3.35482 9.125C3.31315 9.36111 3.19871 9.54167 3.01148 9.66667C2.82426 9.79167 2.61232 9.83333 2.37565 9.79167ZM8.25065 3.58333C7.79232 3.58333 7.40009 3.42028 7.07398 3.09417C6.74787 2.76806 6.58454 2.37556 6.58398 1.91667C6.58398 1.45833 6.74732 1.06611 7.07398 0.74C7.40065 0.413889 7.79287 0.250556 8.25065 0.25C8.70898 0.25 9.10148 0.413333 9.42815 0.74C9.75482 1.06667 9.91787 1.45889 9.91732 1.91667C9.91732 2.375 9.75426 2.7675 9.42815 3.09417C9.10204 3.42083 8.70954 3.58389 8.25065 3.58333Z"
                                fill="currentcolor"
                            />
                        </svg>
                    </span>
                    {{--
                        <select
                        id=""
                        class="w-full sass-ui openInput pl-2"
                        name=""
                        aria-label="activities"
                        onchange="setActivity(event)"
                        >
                        <option disabled selected>Activities</option>
                        @foreach ($userActivities as $activity)
                        <option value="{{ $activity["slug"] }}">
                        {{ $activity["name"] }}
                        </option>
                        @endforeach
                        </select>
                    --}}
                    <div
                        x-data="{
                            open: false,
                            selected: 'Activities',
                            toggle() {
                                if (this.open) {
                                    return this.close()
                                }

                                this.$refs.button.focus()

                                this.open = true
                            },
                            close(focusAfter) {
                                if (! this.open) return

                                this.open = false

                                focusAfter && focusAfter.focus()
                            },
                            select(option, value) {
                                this.selected = option
                                this.close()
                                const event = { target: { value: value } }
                                setActivity(event)
                            },
                        }"
                        x-on:keydown.escape.prevent.stop="close($refs.button)"
                        x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                        x-id="['activities-button']"
                        class="relative w-full"
                    >
                        <!-- Button and rest of the component... -->
                        <button
                            x-ref="button"
                            x-on:click="toggle()"
                            :aria-expanded="open.toString()"
                            :aria-controls="$id('dropdown-button')"
                            type="button"
                            class="flex items-center justify-between font-normal gap-2 bg-white py-2.5 w-full"
                        >
                            <span x-text="selected"></span>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-gray-400"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>
                        <!-- Panel -->
                        <ul
                            x-ref="panel"
                            x-show="open"
                            x-transition.origin.top.left
                            x-on:click.outside="close($refs.button)"
                            :id="$id('activities-button')"
                            style="display: none"
                            class="absolute left-0 mt-2 list-none w-full rounded bg-white shadow-md z-[999]"
                        >
                            {{-- <option disabled selected>Activities</option> --}}
                            @foreach ($userActivities as $activity)
                                {{--
                                    <option value="{{ $activity["slug"] }}">
                                    {{ $activity["name"] }}
                                    </option>
                                --}}
                                <li
                                    x-on:click="select('{{ $activity["name"] }}', '{{ $activity["slug"] }}')"
                                    class="w-full first-of-type:rounded-t-md cursor-pointer last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                                >
                                    {{ $activity["name"] }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div
                    class="flex search-item items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30"
                >
                    <span class="inline-block pr-2">
                        <svg
                            fill="none"
                            height="16"
                            viewBox="0 0 20 16"
                            width="20"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M4.99935 7.16683V10.5002M14.9993 5.50016V8.83349M14.166 1.3335C16.2066 1.3335 17.3103 1.6458 17.8594 1.88803C17.9326 1.92029 17.9691 1.93642 18.0747 2.03714C18.1379 2.09751 18.2534 2.27466 18.2831 2.3569C18.3327 2.49411 18.3327 2.56911 18.3327 2.71911V11.6761C18.3327 12.4334 18.3327 12.8121 18.2191 13.0067C18.1036 13.2047 17.9922 13.2967 17.776 13.3728C17.5634 13.4476 17.1343 13.3652 16.2762 13.2003C15.6755 13.0849 14.9631 13.0002 14.166 13.0002C11.666 13.0002 9.16601 14.6668 5.83268 14.6668C3.79209 14.6668 2.6884 14.3545 2.13925 14.1123C2.06612 14.08 2.02955 14.0639 1.92402 13.9632C1.86075 13.9028 1.74528 13.7257 1.71557 13.6434C1.66602 13.5062 1.66602 13.4312 1.66602 13.2812L1.66602 4.32421C1.66602 3.5669 1.66602 3.18825 1.77958 2.99362C1.8951 2.79563 2.00651 2.70359 2.22273 2.62751C2.4353 2.55271 2.86438 2.63515 3.72254 2.80004C4.3232 2.91545 5.03558 3.00016 5.83268 3.00016C8.33268 3.00016 10.8327 1.3335 14.166 1.3335ZM12.0827 8.00016C12.0827 9.15075 11.1499 10.0835 9.99935 10.0835C8.84875 10.0835 7.91601 9.15075 7.91601 8.00016C7.91601 6.84957 8.84875 5.91683 9.99935 5.91683C11.1499 5.91683 12.0827 6.84957 12.0827 8.00016Z"
                                stroke="currentcolor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.67"
                            />
                        </svg>
                    </span>

                    <div
                        x-data="{
                            open: false,
                            selected: 'Budget',
                            toggle() {
                                if (this.open) {
                                    return this.close()
                                }

                                this.$refs.button.focus()

                                this.open = true
                            },
                            close(focusAfter) {
                                if (! this.open) return

                                this.open = false

                                focusAfter && focusAfter.focus()
                            },
                            select(option, value) {
                                this.selected = option
                                this.close()
                                const event = { target: { value: value } }
                                setPrice(event)
                            },
                        }"
                        x-on:keydown.escape.prevent.stop="close($refs.button)"
                        x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                        x-id="['price-button']"
                        class="relative w-full"
                    >
                        <!-- Button and rest of the component... -->
                        <button
                            x-ref="button"
                            x-on:click="toggle()"
                            :aria-expanded="open.toString()"
                            :aria-controls="$id('dropdown-button')"
                            type="button"
                            class="flex items-center justify-between font-normal gap-2 bg-white py-2.5 w-full"
                        >
                            <span x-text="selected"></span>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-gray-400"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>
                        <!-- Panel -->
                        <ul
                            x-ref="panel"
                            x-show="open"
                            x-transition.origin.top.left
                            x-on:click.outside="close($refs.button)"
                            :id="$id('price-button')"
                            style="display: none"
                            class="absolute left-0 mt-2 list-none w-full rounded bg-white shadow-md z-[999]"
                        >
                            <li
                                x-on:click="select('Below $200', '[0,200]')"
                                class="w-full first-of-type:rounded-t-md cursor-pointer last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                            >
                                Below $200
                            </li>

                            <li
                                x-on:click="select('Above $200', '[200,0]')"
                                class="w-full first-of-type:rounded-t-md cursor-pointer last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                            >
                                Above $200
                            </li>
                        </ul>
                    </div>
                </div>
                <div
                    class="flex search-item items-center flex-1 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3"
                >
                    <span class="inline-block pr-2">
                        <svg
                            fill="none"
                            height="20"
                            viewBox="0 0 20 20"
                            width="20"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M17.5 8.33317H2.5M13.3333 1.6665V4.99984M6.66667 1.6665V4.99984M7.5 13.3332L9.16667 14.9998L12.9167 11.2498M6.5 18.3332H13.5C14.9001 18.3332 15.6002 18.3332 16.135 18.0607C16.6054 17.821 16.9878 17.4385 17.2275 16.9681C17.5 16.4334 17.5 15.7333 17.5 14.3332V7.33317C17.5 5.93304 17.5 5.23297 17.2275 4.69819C16.9878 4.22779 16.6054 3.84534 16.135 3.60565C15.6002 3.33317 14.9001 3.33317 13.5 3.33317H6.5C5.09987 3.33317 4.3998 3.33317 3.86502 3.60565C3.39462 3.84534 3.01217 4.22779 2.77248 4.69819C2.5 5.23297 2.5 5.93304 2.5 7.33317V14.3332C2.5 15.7333 2.5 16.4334 2.77248 16.9681C3.01217 17.4385 3.39462 17.821 3.86502 18.0607C4.3998 18.3332 5.09987 18.3332 6.5 18.3332Z"
                                stroke="currentcolor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.67"
                            />
                        </svg>
                    </span>

                    <x-select
                        @selected.window="handleSelectedEvent($event, 'select1')"
                        :options="['2 Days' => '[0,2]', '6 Days' => '[0,6]', '8 Days' => '[0,8]', '10 Days' => '[0,10]']"
                    />
                    <x-select
                        @selected.window="handleSelectedEvent($event, 'select2')"
                        :options="['2 Days' => '[0,2]', '6 Days' => '[0,6]', '8 Days' => '[0,8]', '10 Days' => '[0,10]']"
                    />

                    {{--
                        <div
                        x-data="{
                        open: false,
                        selected: 'Duration',
                        toggle() {
                        if (this.open) {
                        return this.close()
                        }
                        
                        this.$refs.button.focus()
                        
                        this.open = true
                        },
                        close(focusAfter) {
                        if (! this.open) return
                        
                        this.open = false
                        
                        focusAfter && focusAfter.focus()
                        },
                        select(option, value) {
                        this.selected = option
                        this.close()
                        console.log('Selected value:', value)
                        // Mimic an event object and call setDuration
                        const event = { target: { value: value } }
                        setDuration(event)
                        },
                        }"
                        x-on:keydown.escape.prevent.stop="close($refs.button)"
                        x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                        x-id="['dropdown-button']"
                        class="relative w-full"
                        >
                        <!-- Button and rest of the component... -->
                        <button
                        x-ref="button"
                        x-on:click="toggle()"
                        :aria-expanded="open.toString()"
                        :aria-controls="$id('dropdown-button')"
                        type="button"
                        class="flex items-center justify-between font-normal gap-2 bg-white py-2.5 w-full"
                        >
                        <span x-text="selected"></span>
                        <!-- Display selected value -->
                        
                        <!-- Heroicon: chevron-down -->
                        <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 text-gray-400"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                        >
                        <path
                        fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"
                        />
                        </svg>
                        </button>
                        <!-- Panel -->
                        <ul
                        x-ref="panel"
                        x-show="open"
                        x-transition.origin.top.left
                        x-on:click.outside="close($refs.button)"
                        :id="$id('dropdown-button')"
                        style="display: none"
                        class="absolute left-0 mt-2 list-none w-full rounded bg-white shadow-md z-[999]"
                        >
                        <li
                        x-on:click="select('2 Days', '[0,2]')"
                        class="w-full first-of-type:rounded-t-md cursor-pointer last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                        >
                        2 Days
                        </li>
                        
                        <li
                        x-on:click="select('6 Days', '[0,6]')"
                        class="w-full first-of-type:rounded-t-md cursor-pointer last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                        >
                        6 Days
                        </li>
                        <li
                        x-on:click="select('8 Days', '[0,8]')"
                        class="w-full first-of-type:rounded-t-md cursor-pointer last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                        >
                        8 Days
                        </li>
                        
                        <li
                        x-on:click="select('10 Days', '[0,10]')"
                        class="w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500"
                        >
                        10 Days
                        </li>
                        </ul>
                        </div>
                    --}}
                </div>

                <div class="flex items-center search-item basis-[57px]">
                    <a
                        id="searchButton"
                        class="flex justify-center items-center p-[17px] w-full md:w-auto bg-gradient-custom rounded-lg"
                        href="{{ isset($userSeo["trip"]) ? "/" . $userSeo["trip"] . "?destination=" : "/" }}"
                        aria-label="link"
                    >
                        <svg
                            fill="none"
                            height="20"
                            viewBox="0 0 20 20"
                            width="20"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M19 19L13.0001 13M15 8C15 11.866 11.866 15 8 15C4.13401 15 1 11.866 1 8C1 4.13401 4.13401 1 8 1C11.866 1 15 4.13401 15 8Z"
                                stroke="white"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                            />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @endif
</section>

<script>
    let filterDestination = null;
    let filterActivity = null;
    let minPrice = null;
    let maxPrice = null;
    let startDuration = null;
    let endDuration = null;
    function setDestination(e) {
        filterDestination = e.target.value;
        generateUrl();
    }
    function setActivity(e) {
        filterActivity = e.target.value;
        generateUrl();
    }
    function setPrice(e) {
        let selectedPrice = JSON.parse(e.target.value);
        minPrice = selectedPrice[0];
        maxPrice = selectedPrice[1];
        generateUrl();
    }
    function setDuration(e) {
        try {
            let selectedDuration = JSON.parse(e.target.value);
            startDuration = selectedDuration[0];
            endDuration = selectedDuration[1];
            generateUrl();
        } catch (error) {
            console.error('Error parsing duration:', error);
            // Handle the error appropriately
        }
    }
    // function handleSelectedEvent(event) {

    //     console.log('Option selected:', event.detail.value);

    // }
    // function initComponent() {
    //     console.log('Component initialized');
    //     return {
    //         handleSelectedEvent(event){
    //             console.log('Option selected:', event.detail.value);
    //         }
    //     };
    // }
    document.addEventListener('DOMContentLoaded', function () {
        console.log('DOM loaded');
        window.addEventListener('selected', function (event) {
            console.log('Option selected:', event.detail.value);
            // Assuming event.detail contains an identifier alongside the value
            if (event.detail.id === 'select1') {
                console.log(
                    'Option selected from select1:',
                    event.detail.value,
                );
            } else if (event.detail.id === 'select2') {
                console.log(
                    'Option selected from select2:',
                    event.detail.value,
                );
            }
        });
    });

    function generateUrl() {
        let baseUrl = '<?php echo $userSeo["trip"]; ?>' + '?';
        if (filterDestination !== null) {
            baseUrl += 'destination=' + filterDestination;
        }
        if (filterActivity !== null) {
            baseUrl += '&activity=' + filterActivity;
        }
        if (minPrice !== null) {
            baseUrl += '&minPrice=' + minPrice;
        }
        if (maxPrice !== null) {
            baseUrl += '&maxPrice=' + maxPrice;
        }

        if (startDuration !== null) {
            baseUrl += '&startDuration=' + startDuration;
        }
        if (endDuration !== null) {
            baseUrl += '&endDuration=' + endDuration;
        }

        document.getElementById('searchButton').href = baseUrl;
    }
</script>
