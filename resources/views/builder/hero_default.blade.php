{{-- <link
    rel="stylesheet"
    href="{{ asset("noUiSlider/dist/nouislider.min.css") }}"
/> --}}
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<style>
    .noUi-target {
        --range-height: 8px;
        --range-radius: 4px;
        --inner-bg: #E5E5E5;
        --slider-handle-height: 24px;
        --slider-handle-width: 24px;
        --slider-handle-bg box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);
        --slider-handle-border: 1.5px solid rgb(var(--primary-color-100));
    }

    .noUi-target {
        border-radius: var(--range-radius);
        background: var(--inner-bg);
        border: 0;
    }

    .noUi-horizontal .noUi-handle {
        top: -9px;
    }

    .noUi-horizontal,
    .noUi-connects {
        height: var(--range-height);
    }

    .noUi-connect {
        background: rgb(var(--primary-color-100, #2A85FF));
        border-radius: var(--range-radius);
    }

    .noUi-target .noUi-handle:after,
    .noUi-handle:before {
        display: none;
    }

    .noUi-handle {
        cursor: grab;
        background: var(--slider-handle-bg, #fff) !important;
        border: var(--slider-handle-border, 0) !important;
        border-radius: 9999px;
        height: var(--slider-handle-height, 16px) !important;
        /* right: calc(var(--slider-handle-width, 16px)/2*-1);
                                    top: calc((var(--slider-handle-height, 16px) - var(--slider-height, 6px))/2*-1 + -1px); */
        width: var(--slider-handle-width, 16px) !important;
    }

    .noUi-handle .noUi-active {
        cursor: grabbing;
    }

    .filter-content {
        overflow-y: hidden;
        max-height: 1500px !important;
        transition: max-height 0.5s ease-in-out;
        animation-iteration-count: infinite;
        animation-direction: alternate;
    }

    .filter-content.hide {
        max-height: 0 !important;
        transition: max-height 0.5s ease-in-out;
        animation-iteration-count: infinite;
        animation-direction: alternate;
    }
</style>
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

    .hero-section video {
        width: 100%;
        height: 100%;
    }
</style>
@if ($style_settings && $style_settings[5] && $style_settings[5]->value)
    <style>
        {{ $style_settings[5]->value }}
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
                        class="aspect-[16/9] max-xl:h-full object-cover object-center hero-video-wrapper"
                    >
                        @php
                            $iframe = $layout_settings[0]->options->video->value;
                            $explode_string = explode("src", $iframe);
                            $get_source = explode('"', $explode_string[1]);
                            $src = $get_source[1];

                            // Check if the src contains 'youtube' or 'vimeo'
                            if (strpos($src, "youtube") !== false) {
                                $videoId = explode("/", parse_url($src, PHP_URL_PATH))[2];
                                $src =
                                    strpos($src, "?") !== false
                                        ? "$src&mute=1&autoplay=1&loop=1&playlist=$videoId"
                                        : "$src?mute=1&autoplay=1&loop=1&playlist=$videoId";
                            } elseif (strpos($src, "vimeo") !== false) {
                                $src =
                                    strpos($src, "?") !== false
                                        ? "$src&autoplay=true&loop=true&muted=true"
                                        : "$src?autoplay=true&loop=true&muted=true";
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
                            src="{{ $thumbnail }}"
                            alt="hero banner image"
                            class="object-cover w-full h-full mx-auto hero-banner-img"
                            srcset=""
                            width="1920"
                            height="802"
                        />
                    </div>
                @endif
            @elseif ($layout_settings && $layout_settings[0] && $layout_settings[0]->value == "image")
                @if ($layout_settings[0]->options->image->value)
                    <img
                        src="{{ $thumbnail }}"
                        alt="{{ $layout_settings[0]->options->image->value->alt_text }}"
                        class="object-cover w-full h-full mx-auto"
                        width="{{ $layout_settings[0]->options->image->value->width }}"
                        height="{{ $layout_settings[0]->options->image->value->height }}"
                    />
                @else
                    <img
                        src="{{ $thumbnail }}"
                        alt="hero banner image"
                        class="object-cover w-full h-full mx-auto hero-banner-img"
                        width="1920"
                        height="802"
                    />
                @endif
            @else
                <img
                    src="{{ $thumbnail }}"
                    alt="hero banner image"
                    class="object-cover w-full h-full mx-auto hero-banner-img"
                    srcset=""
                    width="1920"
                    height="802"
                />
            @endif
        </div>
        @php
            $textAlignment = $style_settings && $style_settings[0] && $style_settings[0]->value ? $style_settings[0]->value : "left";
            $overlay = $layout_settings[0] && $layout_settings[0]->options->image && $layout_settings[0]->options->image->opacity ? $layout_settings[0]->options->image->opacity : "80";
            $imageOverlay = 0.8;
            if ($textAlignment === "left") {
                $imageOverlay = "background-image:linear-gradient(90deg, rgba(0,0,0,calc($overlay / 100)) 0%, rgba(0,0,0,0) 69.03%)";
            } elseif ($textAlignment === "center") {
                $imageOverlay = "background-color:rgba(0,0,0,calc($overlay/100))";
            } elseif ($textAlignment === "right") {
                $imageOverlay = "background-image:linear-gradient(270deg, rgba(0,0,0,calc($overlay / 100)) 0%, rgba(0,0,0,0) 69.03%)";
            } else {
                $imageOverlay = "background-image:linear-gradient(90deg, rgba(0,0,0,calc($overlay / 100)) 0%, rgba(0,0,0,0) 69.03%)";
            }
            $animation = $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value : "none";
            $animationSpeed = $style_settings && $style_settings[3] && $style_settings[3]->value ? $style_settings[3]->value : "slow";
            $animationDelay = $style_settings && $style_settings[4] && $style_settings[4]->value ? floatval($style_settings[4]->value) : 0;
        @endphp

        <div
            class="relative bg-overlay"
            style="
                {{ $layout_settings[0]->value == "image" || $layout_settings[0]->value == "video" ? $imageOverlay : "" }}
            "
        >
            <div
                class="relative container-1320 mx-auto pb-[100px] pt-[60px] md:pt-[170px] {{ $layout_settings[0]->value == "video" ? "md:pb-[220px]" : "md:pb-[276px]" }}"
            >
                <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                <div class="relative max-w-[634px] hero-alignment" style="">
                    @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
                        <h1
                            class="text-white title text-tc_5xl md:[font-size:var(--headingFontSize,64px)] font-bold md:leading-[1.3] {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                            @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                        >
                            {!! $layout_settings[1]->value !!}
                        </h1>
                    @endif

                    @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value)

                        <p
                            class=" description textarea-content text-tc_sm md:[font-size:var(--descriptionFontSize,22px)]  mt-6 text-white {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                            @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                        >
                            {!! nl2br(e($layout_settings[2]->value))     !!}
                        </p>


                    @endif

                    @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                        @if ($animation != 'none') <div class="{{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}" @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*2 }}ms;" @endif> @endif
                        <x-button
                            link="true"
                            href="{{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value ? $layout_settings[4]->value :'javascript:void(0);' }}"
                            outline="true"
                            class="inline-block px-10 outline-btn py-3.5 mt-8 [&:not(:hover)]:!text-[rgb(var(--base-color-80))] font-semibold !border-none"
                        >
                            {{ $layout_settings[3]->value }}
                        </x-button>
                        @if ($animation != 'none') </div> @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if ($layout_settings && $layout_settings[5] && $layout_settings[5]->value)
        <div class="-mt-[46px] px-4 relative trip-search z-10">
            <div
                class="shadow-15 bg-white max-w-[1098px] mx-auto md:flex md:items-center p-4 rounded-2xl {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*3 }}ms;" @endif
            >
                <div
                    class="relative pl-7 search-item text-tc_sm flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30"
                >
                    <span
                        class="inline-block absolute top-[4px] left-0 text-base-50"
                    >
                        <x-svgs.NavigationPointerSvg />
                    </span>

                    <?php $destinations = []; ?>

                    @foreach ($userDestinations as $value)
                        @foreach ($value as $destination)
                            @if ($destination["parent_id"])
                                <?php $destinations[
                                    '<span class="inline-block pl-3 child-element">' . $destination["name"] . "</span>"
                                ] = $destination["slug"]; ?>
                            @else
                                <?php $destinations[$destination["name"]] = $destination["slug"]; ?>
                            @endif
                        @endforeach
                    @endforeach

                    <x-select :type="$translations['Destinations']" :options="$destinations" />
                </div>
                <div
                    class="relative pl-7 text-tc_sm search-item flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30"
                >
                    <span
                        class="inline-block absolute top-[4px] left-0 text-base-50"
                    >
                        <x-svgs.HikingSvg />
                    </span>

                    <?php $activities = []; ?>

                    @foreach ($userActivities as $activity)
                        <?php $activities[$activity["name"]] = $activity["slug"]; ?>
                    @endforeach

                    <x-select :type="$translations['Activities']" :options="$activities" />
                </div>

                <div
                    class="relative pl-7 text-tc_sm items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30"
                    x-data="budgetComponent()"
                    x-on:keydown.escape.prevent.stop="close(document.querySelector('.dropdown-button'))"
                    x-on:click.outside="close(document.querySelector('.dropdown-button'))"
                >
                    <span
                        class="inline-block absolute top-[6px] left-0 text-base-50"
                    >
                        <x-svgs.BankNoteSvg />
                    </span>
                    <button
                        x-ref="button"
                        x-on:click="toggle()"
                        :aria-expanded="open.toString()"
                        type="button"
                        class="dropdown-button flex items-center justify-between font-normal gap-2 bg-white w-full"
                    >
                        <span x-html="budgetLable"></span>
                        <span class="inline-block text-base-50 rotate-180">
                            <x-svgs.ChevronDownSvg />
                        </span>
                    </button>

                    <div
                        x-ref="panel"
                        x-show="open"
                        x-transition.origin.top.left
                        x-on:click.outside="close(document.querySelector('.dropdown-button'))"
                        style="display: none"
                        class="absolute top-full left-0 w-full rounded bg-white shadow-md z-[999]"
                    >
                        <div class="dropdown-panel px-4 py-2.5 text-left">
                            <div
                                class="filter-item"
                                x-data="{ activePrice: true }"
                            >
                                <div
                                    class="transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] filter-content"
                                >
                                    <div class="mt-4">
                                        <div class="pr-[18px] pl-[7px]">
                                            <div
                                                class="budgetSlider"
                                                wire:ignore
                                            ></div>
                                        </div>
                                        <div
                                            class="flex gap-1 items-center justify-between mt-4 font-semibold"
                                        >
                                            <span
                                                class="py-1 px-2 text-[12px] border border-[rgb(var(--base-color-20))] rounded shadow-[0px_12px_16px_-4px_#10182814]"
                                                x-html="minPrice"
                                            ></span>
                                            <span
                                                class="py-1 border text-[12px] px-2 rounded shadow-[0px_12px_16px_-4px_#10182814]"
                                                x-html="maxPrice"
                                            ></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="relative pl-7 text-tc_sm search-item flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 border-base-30"
                    x-data="durationComponent()"
                    x-on:keydown.escape.prevent.stop="close(document.querySelector('.dropdown-button'))"
                    x-on:click.outside="close(document.querySelector('.dropdown-button'))"
                >
                    <span
                        class="inline-block absolute top-1 left-0 text-base-50"
                    >
                        <x-svgs.ClockSvg />
                    </span>
                    <button
                        x-ref="button1"
                        x-on:click="toggle()"
                        :aria-expanded="open.toString()"
                        type="button"
                        class="dropdown-button flex items-center justify-between font-normal gap-2 bg-white w-full"
                    >
                        <span x-html="durationLable"></span>
                        <span class="inline-block text-base-50 rotate-180">
                            <x-svgs.ChevronDownSvg />
                        </span>
                    </button>
                    <div
                        x-ref="panel1"
                        x-show="open"
                        x-transition.origin.top.left
                        x-on:click.outside="close(document.querySelector('.dropdown-button'))"
                        style="display: none"
                        class="dropdown-panel absolute left-0 w-full rounded bg-white shadow-md z-[999]"
                    >
                        <div
                            class="cursor-pointer px-4 py-2.5 text-left border-[rgb(var(--base-color-30))]"
                        >
                            <div
                                class="filter-item"
                                x-data="{ activePrice: true }"
                            >
                                <div
                                    class="transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] filter-content"
                                >
                                    <div class="mt-4">
                                        <div class="pr-[18px] pl-[7px]">
                                            <div
                                                class="durationSlider"
                                                wire:ignore
                                            ></div>
                                        </div>
                                        <div
                                            class="flex gap-1 items-center justify-between mt-4 font-semibold"
                                        >
                                            <span
                                                class="py-1 px-2 text-[12px] border border-[rgb(var(--base-color-20))] rounded shadow-[0px_12px_16px_-4px_#10182814]"
                                                x-html="startDuration"
                                            ></span>
                                            <span
                                                class="py-1 border text-[12px] px-2 rounded shadow-[0px_12px_16px_-4px_#10182814]"
                                                x-html="endDuration"
                                            ></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="relative pl-7 search-item flex-1 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-3 md:mr-3 text-tc_sm"
                >
                    <span
                        class="inline-block absolute top-[4px] left-0 text-base-50"
                    >
                        <x-svgs.CalenderCheckSvg />
                    </span>
                    <x-select :type="$translations['Choose a Date']" :options="$dateLists" />
                </div>

                <div class="flex items-center search-item basis-[57px]">
                    <a
                        id="searchButton"
                        class="flex justify-center items-center p-[17px] w-full md:w-auto bg-gradient-custom rounded"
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

{{-- <script src="{{ asset("noUiSlider/dist/nouislider.min.js") }}" defer></script> --}}
<script>
   let noUiSliderLoaded = false;

async function loadNoUiSlider() {
    if (noUiSliderLoaded) {
        return Promise.resolve();
    }

    return new Promise((resolve, reject) => {
        // Load CSS
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = "{{ asset('noUiSlider/dist/nouislider.min.css') }}";
        document.head.appendChild(link);

        // Load JS
        const script = document.createElement('script');
        script.src = "{{ isDevEnv() ? asset('noUiSlider/dist/nouislider.min.js') :  secure_asset('noUiSlider/dist/nouislider.min.js') }}";
        script.onload = () => {
            noUiSliderLoaded = true;
            resolve();
        };
        script.onerror = () => {
            reject(new Error('Failed to load noUiSlider'));
        };
        document.head.appendChild(script);
    });
}
    // Preloading the banner image
    document.addEventListener('DOMContentLoaded', function () {
        if ('{{ $thumbnail }}') {
            const preloadLink = document.createElement('link');
            preloadLink.rel = 'preload';
            preloadLink.as = 'image';
            preloadLink.href = '{{ $thumbnail }}';
            document.head.appendChild(preloadLink);
        }
    });
    let filterDestination = null;
    let filterActivity = null;
    let minPrice = null;
    let maxPrice = null;
    let startDuration = null;
    let endDuration = null;
    let date = null;



    function budgetComponent() {
        return {
            open: false,
            budgetLable: "{{ $translations['Budget'] }}",
            minPrice: 0,
            maxPrice: {{ $maxPrice }},
            scriptLoaded: false,
            async toggle() {
            try {
                this.open = !this.open;
                if (this.open) {
                    this.$refs.button.focus();
                    if (!this.scriptLoaded) {
                        await loadNoUiSlider();
                        this.scriptLoaded = true;
                    }
                    this.initSlider();
                } else {
                    this.close();
                }
            } catch (error) {
                console.error('Failed to load noUiSlider:', error);
            }
        },
            close(focusAfter = null) {
                this.open = false;
            },
            initSlider() {
                const budgetSlider =
                    this.$refs.panel.querySelector('.budgetSlider');
                if (!budgetSlider.noUiSlider) {
                    noUiSlider.create(budgetSlider, {
                        start: [0, {{ $maxPrice }}],
                        step: 10,
                        connect: true,
                        range: {
                            min: 0,
                            max: {{ $maxPrice }},
                        },

                        format: {
                            to: function (value) {
                                return value.toFixed();
                            },
                            from: function (value) {
                                return value;
                            },
                        },
                    });
                    budgetSlider.noUiSlider.on('set', (values) => {
                        this.budgetLable = `${values[0]} - ${values[1]}`;
                        this.minPrice = values[0];
                        this.maxPrice = values[1];
                        minPrice = values[0];
                        maxPrice = values[1];
                        generateUrl();
                    });
                }
            },
        };
    }

    function durationComponent() {
        return {
            open: false,
            durationLable: "{{ $translations['Duration'] }}",
            startDuration: 0,
            endDuration: "{{ $endDuration }}",
            scriptLoaded: false,
            async toggle() {
            try {
                this.open = !this.open;
                if (this.open) {
                    this.$refs.button1.focus();
                    if (!this.scriptLoaded) {
                        await loadNoUiSlider();
                        this.scriptLoaded = true;
                    }
                    this.initSlider();
                } else {
                    this.close();
                }
            } catch (error) {
                console.error('Failed to load noUiSlider:', error);
            }
        },
            close(focusAfter = null) {
                this.open = false;
            },
            initSlider() {
                const durationSlider =
                    this.$refs.panel1.querySelector('.durationSlider');
                if (!durationSlider.noUiSlider) {
                    noUiSlider.create(durationSlider, {
                        start: [0, parseInt("{{ $endDuration }}")],
                        step: 1,
                        connect: true,
                        range: {
                            min: 0,
                            max: parseInt("{{ $endDuration }}"),
                        },
                        format: {
                            to: function (value) {
                                return value.toFixed();
                            },
                            from: function (value) {
                                return value;
                            },
                        },
                    });
                    durationSlider.noUiSlider.on('set', (values) => {
                        this.durationLable = `${values[0]} - ${values[1]}`;
                        this.startDuration = values[0];
                        this.endDuration = values[1];
                        startDuration = values[0];
                        endDuration = values[1];
                        generateUrl();
                    });
                }
            },
        };
    }

    document.addEventListener('DOMContentLoaded', function () {
        window.addEventListener('selected', function (event) {
            if (event.detail.type === "{{ $translations['Duration'] }}") {
                const data = JSON.parse(event.detail.value);
                startDuration = data[0];
                endDuration = data[1];
                generateUrl();
            }
            if (event.detail.type === "{{ $translations['Budget'] }}") {
                const data = JSON.parse(event.detail.value);
                minPrice = data[0];
                maxPrice = data[1];
                generateUrl();
            }
            if (event.detail.type === "{{ $translations['Activities'] }}") {
                filterActivity = event.detail.value;
                generateUrl();
            }
            if (event.detail.type === "{{ $translations['Destinations'] }}") {
                filterDestination = event.detail.value;
                generateUrl();
            }
            if (event.detail.type === "{{ $translations['Choose a Date'] }}") {
                date = event.detail.value;
                generateUrl();
            }
        });
        document.querySelector('.hero-section video')?.play();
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
        if (date !== null) {
            baseUrl += '&date=' + date;
        }
        document.getElementById('searchButton').href = baseUrl;
    }
</script>
