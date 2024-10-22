@section("meta")
    @include("frontend.partials.meta-headers", ["section_title" => ucwords($title)])
@endsection

@assets
    <link
        rel="stylesheet"
        href="{{ asset("noUiSlider/dist/nouislider.min.css") }}"
    />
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
    @stack("styles")
@endassets

<div>
    <div class="border-b border-[rgb(var(--base-color-30))]">
        @livewire("header", ["navigations" => $navigations])
    </div>
    <div class="">
        <div class="container-1320 mx-auto">
            {{-- @if ($breadcrumb_settings['enabled']) --}}
            {{--
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
            --}}
            {{-- @endif --}}
        </div>
        <div class="lg:max-w-[1352px] lg:px-4 lg:mx-auto">
            <div class="mt-6 flex flex-col lg:flex-row gap-10">
                <div
                    class="flex-[0_0_313px] hidden min-[1201px]:block mb-8 md:mb-12"
                >
                    <div
                        class="rounded-[32px] px-6 py-8 border border-[rgb(var(--base-color-20))] shadow-6 sticky top-3"
                    >
                        <div class="flex justify-between items-center">
                            <h2 class="text-tc_xl filter-title">
                                Sort & Filter
                            </h2>
                            <div>
                                <button
                                    onclick="clearFilters()"
                                    class="underline-offset-4 clear-btn font-normal text-tc_sm !bg-white hover:underline-offset-[6px] underline !text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90"
                                >
                                    Clear all
                                </button>
                            </div>
                        </div>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-6"
                        ></div>
                        @php
                            $isDurationAvailable = false;
                            if (isset($params)) {
                                $isDurationAvailable = in_array("startDuration", array_keys($params));
                            }
                        @endphp

                        <div
                            class="filter-item"
                            x-data="{
                                activeDuration: {{ $isDurationAvailable ? "false" : "true" }},
                            }"
                            x-cloak
                        >
                            <div
                                class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDuration = !activeDuration"
                            >
                                <h3 class="filter-item__title">Duration</h3>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDuration ? 'rotate-180' : 'rotate-0'"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeDuration ? 'hide' : ''"
                            >
                                <div class="mt-4">
                                    <div class="">
                                        <div class="pr-[18px] pl-[7px]">
                                            <div
                                                class="durationSlider"
                                                wire:ignore
                                            ></div>
                                        </div>
                                        <div
                                            class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold slider-info"
                                        >
                                            <span
                                                class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                            >
                                                {{ $filterDurations ? (int) $filterDurations[0] : 0 }}
                                            </span>
                                            <span
                                                class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                            >
                                                {{ $filterDurations ? (int) $filterDurations[1] : $durations->last() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-6"
                        ></div>
                        @php
                            $isDateAvailable = false;
                            if (isset($params)) {
                                $isDateAvailable = in_array("date", array_keys($params));
                            }
                        @endphp

                        <div
                            class="filter-item"
                            x-data="{ activeDate: {{ $isDateAvailable ? "false" : "true" }} }"
                            x-cloak
                        >
                            <div
                                class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDate = !activeDate"
                            >
                                <h3 class="filter-item__title">Dates</h3>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDate ? 'rotate-180' : 'rotate-0'"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="overflow-hidden transition-all text-tc_sm filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeDate ? 'hide' : ''"
                            >
                                <ul class="mt-4 space-y-6">
                                    @foreach ($monthLists as $key => $month)
                                        <li
                                            class="flex gap-3 items-center justify-between"
                                        >
                                            <label
                                                class="inline-flex gap-3 items-center"
                                                for="{{ $month["date"] }}"
                                            >
                                                <span
                                                    class="relative flex items-center rounded-full cursor-pointer"
                                                >
                                                    <input
                                                        type="radio"
                                                        wire:model.live="filterDates"
                                                        type="radio"
                                                        name="filterDate"
                                                        id="{{ $month["date"] }}"
                                                        value="{{ $month["date"] }}"
                                                        class="peer relative h-5 w-5 cursor-pointer appearance-none openInput rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all duration-300 ease-in-out checked:border-[rgb(var(--primary-color-100))]"
                                                    />
                                                    <span
                                                        class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"
                                                    ></span>
                                                </span>
                                                <span class="cursor-pointer">
                                                    {{ $key }}
                                                </span>
                                            </label>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                            >
                                                {{ $month["count"] }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-6"
                        ></div>
                        @php
                            $isPriceAvailable = false;
                            if (isset($params)) {
                                $isPriceAvailable = in_array("minPrice", array_keys($params));
                            }
                        @endphp

                        <div
                            class="filter-item"
                            x-data="{ activePrice: {{ $isPriceAvailable ? "false" : "true" }} }"
                            x-cloak
                        >
                            <div
                                class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activePrice = !activePrice"
                            >
                                <h3 class="filter-item__title">Price</h3>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activePrice ? 'rotate-180' : 'rotate-0'"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] filter-content"
                                :class="activePrice ? 'hide' : ''"
                            >
                                <div class="mt-4">
                                    <div class="pr-[18px] pl-[7px]">
                                        <div
                                            class="priceSlider"
                                            wire:ignore
                                        ></div>
                                    </div>

                                    <?php $minPrice = $minPrice ?? 0;
                                    $maxPrice = $maxPrice ?? 0; ?>

                                    <div
                                        class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold"
                                    >
                                        <span
                                            class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                        >
                                            {{ $filterPrices ? (int) $filterPrices[0] : $minPrice }}
                                        </span>
                                        <span
                                            class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                        >
                                            {{ $filterPrices ? (int) $filterPrices[1] : $maxPrice }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-6"
                        ></div>
                        @php
                            $isDestinationAvailable = false;
                            if (isset($params)) {
                                $isDestinationAvailable = in_array("destination", array_keys($params));
                            }
                        @endphp

                        <div
                            class="filter-item"
                            x-data="{
                                activeDestination: {{ $isDestinationAvailable ? "false" : "true" }},
                            }"
                            x-cloak
                        >
                            <div
                                class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDestination = !activeDestination"
                            >
                                <h3 class="filter-item__title">Destination</h3>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDestination ? 'rotate-180' : 'rotate-0'"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="overflow-hidden filter-content transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeDestination ? 'hide' : ''"
                            >
                                <div class="mt-4 space-y-6">
                                    @if (count($destinations))
                                        @foreach ($destinations as $destination)
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <div
                                                    class="inline-flex items-center"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            wire:model.live="parentFilterDestinations"
                                                            value="{{ $destination->id }}"
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            id="{{ $destination->slug }}"
                                                        />
                                                        <label
                                                            for="{{ $destination->slug }}"
                                                            class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                    <label
                                                        for="{{ $destination->slug }}"
                                                        class="ml-3 text-tc_sm cursor-pointer"
                                                    >
                                                        {{ $destination->name }}
                                                    </label>
                                                </div>
                                                <span
                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                                >
                                                    {{ $destination->trips_count }}
                                                    {{--
                                                        {{ $destination->parentTripsCount +
                                                        $destination->childDestinations->sum('trips_count') }}
                                                    --}}
                                                </span>
                                            </div>
                                            @if (isset($destination->childDestinations))
                                                @foreach ($destination->childDestinations as $childDestination)
                                                    <div class="pl-3">
                                                        <div
                                                            class="flex items-center justify-between"
                                                        >
                                                            <div
                                                                class="inline-flex items-center"
                                                            >
                                                                <span
                                                                    class="inline-flex items-center"
                                                                >
                                                                    <input
                                                                        wire:model.live="filterDestinations"
                                                                        value="{{ $childDestination->id }}"
                                                                        class="hidden simple-checkbox"
                                                                        type="checkbox"
                                                                        id="{{ $childDestination->slug }}"
                                                                    />
                                                                    <label
                                                                        for="{{ $childDestination->slug }}"
                                                                        class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                                    ></label>
                                                                </span>
                                                                <label
                                                                    for="{{ $childDestination->slug }}"
                                                                    class="ml-3 text-tc_sm cursor-pointer"
                                                                >
                                                                    {{ $childDestination->name }}
                                                                </label>
                                                            </div>
                                                            <span
                                                                class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                                            >
                                                                {{ $childDestination->trips_count }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-6"
                        ></div>
                        @php
                            $isActivityAvailable = false;
                            if (isset($params)) {
                                $isActivityAvailable = in_array("activity", array_keys($params));
                            }
                        @endphp

                        <div
                            class="filter-item"
                            x-data="{
                                activeActivities: {{ $isActivityAvailable ? "false" : "true" }},
                            }"
                        >
                            <div
                                class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeActivities = !activeActivities"
                            >
                                <h3 class="filter-item__title">Activities</h3>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeActivities ? 'rotate-180' : 'rotate-0'"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="overflow-hidden transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeActivities ? 'hide' : ''"
                            >
                                <div class="mt-4 space-y-6">
                                    @php
                                        $activityLimit = 0;
                                    @endphp

                                    @foreach ($activities as $activity)
                                        @php
                                            if ($activityLimit == 4) {
                                                break;
                                            }
                                            $activityLimit++;
                                        @endphp

                                        <div
                                            class="flex items-center justify-between"
                                        >
                                            <div
                                                class="inline-flex items-center"
                                            >
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        class="hidden simple-checkbox"
                                                        type="checkbox"
                                                        wire:model.live="filterActivities"
                                                        value="{{ $activity->id }}"
                                                        id="{{ $activity->slug }}"
                                                    />
                                                    <label
                                                        for="{{ $activity->slug }}"
                                                        class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>
                                                <label
                                                    for="{{ $activity->slug }}"
                                                    class="ml-3 text-tc_sm cursor-pointer"
                                                >
                                                    {{ $activity->name }}
                                                </label>
                                            </div>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                            >
                                                {{ $activity->trips_count }}
                                            </span>
                                        </div>
                                    @endforeach

                                    @if ($showAllActivityFilters)
                                        @foreach ($activities->skip(4) as $activity)
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <div
                                                    class="inline-flex items-center"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            wire:model.live="filterActivities"
                                                            value="{{ $activity->id }}"
                                                            id="{{ $activity->slug }}"
                                                        />
                                                        <label
                                                            for="{{ $activity->slug }}"
                                                            class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                    <label
                                                        for="{{ $activity->slug }}"
                                                        class="ml-3 text-tc_sm cursor-pointer"
                                                    >
                                                        {{ $activity->name }}
                                                    </label>
                                                </div>
                                                <span
                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                                >
                                                    {{ $activity->trips_count }}
                                                </span>
                                            </div>
                                        @endforeach
                                    @endif

                                    @if ($activities->count() > 4)
                                        <x-button-primary-blue
                                            wire:click="toggleShowAllActivityFilters()"
                                            class="py-[11px] text-tc_xs px-6 w-full mt-6"
                                        >
                                            {{ $showAllActivityFiltersText }}
                                        </x-button-primary-blue>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-6"
                        ></div>
                        <div
                            class="filter-item"
                            x-data="{ activeDifficulty: true }"
                            x-cloak
                        >
                            <div
                                class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDifficulty = !activeDifficulty"
                            >
                                <h3 class="filter-item__title">
                                    Difficulty Level
                                </h3>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDifficulty ? 'rotate-180' : 'rotate-0'"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="overflow-hidden transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeDifficulty ? 'hide' : ''"
                            >
                                <div class="mt-4 space-y-6">
                                    @foreach ($difficultyLevels as $difficultyLevel)
                                        <div
                                            class="flex items-center justify-between"
                                        >
                                            <div
                                                class="inline-flex items-center"
                                            >
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        wire:model.live="filterDifficultyLevels"
                                                        value="{{ $difficultyLevel->id }}"
                                                        class="hidden simple-checkbox"
                                                        type="checkbox"
                                                        id="{{ $difficultyLevel->slug }}"
                                                    />
                                                    <label
                                                        for="{{ $difficultyLevel->slug }}"
                                                        class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>
                                                <label
                                                    for="{{ $difficultyLevel->slug }}"
                                                    class="ml-3 text-tc_sm cursor-pointer"
                                                >
                                                    {{ $difficultyLevel->title }}
                                                </label>
                                            </div>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                            >
                                                {{ $difficultyLevel->trips_count }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full mb-8 md:mb-12 overflow-x-hidden">
                    <div class="max-[1200px]:px-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-tc_4xl page-title">
                                {{ $title }}
                            </h2>
                            @if ($trips->total() > 0)
                                <select
                                    wire:change="setSorting($event.target.value)"
                                    aria-label="trip sorting"
                                    class="sass-ui text-tc_xs border border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded-xl hidden min-[1201px]:block max-w-[260px]"
                                >
                                    <option
                                        value="created_at,desc"
                                        {{ $sorting === "created_at,desc" ? "selected" : "" }}
                                    >
                                        Latest
                                    </option>
                                    <option
                                        value="name,asc"
                                        {{ $sorting === "name,asc" ? "selected" : "" }}
                                    >
                                        A-Z
                                    </option>
                                    <option
                                        value="name,desc"
                                        {{ $sorting === "name,desc" ? "selected" : "" }}
                                    >
                                        Z-A
                                    </option>
                                </select>
                            @endif
                        </div>
                        <div class="mt-4 description">
                            {{-- {{ $description }} --}}
                            <x-single-editor-description
                                :content="$description"
                            />
                        </div>
                        <div
                            class="border-b border-[rgb(var(--base-color-20))] mt-6"
                        ></div>
                        <div
                            class="flex gap-4 min-[1200px]:hidden items-center justify-between py-4"
                        >
                            <div class="">
                                <button
                                    class="py-[11px] mobile-filter-toggle hover:border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] rounded-lg border border-[rgb(var(--base-color-30))] gap-2 inline-flex px-6 text-tc_xs"
                                >
                                    <span>
                                        <x-svgs.FilterSvg />
                                    </span>
                                    <span class="hidden sm:block">Filter</span>
                                </button>
                                <div
                                    class="pointer-events-none fixed mobile-filter-content inset-y-0 right-0 flex max-w-full z-[99999] transition-all ease-in-out duration-300 translate-x-full"
                                >
                                    <div
                                        class="max-w-md w-screen pointer-events-auto"
                                    >
                                        <div
                                            class="bg-[rgb(var(--white-color))] pb-9 px-5 shadow-xl h-full small-scroll overflow-y-auto"
                                        >
                                            <div
                                                class="flex items-center pt-9 justify-between bg-[rgb(var(--white-color))] sticky top-0 z-[999]"
                                            >
                                                <button
                                                    class="text-[rgb(var(--base-color-50))] remove-mobile-filter hover:[rgb(var(--primary-color-100))]"
                                                >
                                                    <x-svgs.CrossSvg />
                                                </button>
                                                <h2
                                                    class="font-medium filter-title"
                                                >
                                                    Sort & Filter
                                                </h2>
                                                <button
                                                    onclick="clearFilters()"
                                                    class="underline-offset-4 clear-btn text-tc_sm font-normal hover:underline-offset-[6px] underline text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90"
                                                >
                                                    Clear all
                                                </button>
                                            </div>
                                            <div
                                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                                            ></div>
                                            @php
                                                $isDurationAvailable = false;
                                                if (isset($params)) {
                                                    $isDurationAvailable = in_array("startDuration", array_keys($params));
                                                }
                                            @endphp

                                            <div
                                                class="filter-item"
                                                x-data="{
                                                    activeDuration: {{ $isDurationAvailable ? "false" : "true" }},
                                                }"
                                            >
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDuration = !activeDuration"
                                                >
                                                    <h3
                                                        class="filter-item__title"
                                                    >
                                                        Duration
                                                    </h3>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDuration ? 'rotate-180' : 'rotate-0'"
                                                    >
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden filter-content transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeDuration ? 'hide' : ''"
                                                >
                                                    <div class="mt-4">
                                                        <div class="">
                                                            <div
                                                                class="pr-[18px] pl-[7px]"
                                                            >
                                                                <div
                                                                    class="durationSlider"
                                                                    wire:ignore
                                                                ></div>
                                                            </div>
                                                            <div
                                                                class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold slider-info"
                                                            >
                                                                <span
                                                                    class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                                                >
                                                                    {{ $filterDurations ? (int) $filterDurations[0] : 0 }}
                                                                </span>
                                                                <span
                                                                    class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                                                >
                                                                    {{
                                                                        $filterDurations
                                                                            ? (int) $filterDurations[1]
                                                                            : $durations->last()
                                                                    }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                                            ></div>
                                            @php
                                                $isPriceAvailable = false;
                                                if (isset($params)) {
                                                    $isPriceAvailable = in_array("minPrice", array_keys($params));
                                                }
                                            @endphp

                                            <div
                                                class="filter-item"
                                                x-data="{ activePrice: {{ $isPriceAvailable ? "false" : "true" }} }"
                                            >
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activePrice = !activePrice"
                                                >
                                                    <h3
                                                        class="filter-item__title"
                                                    >
                                                        Price
                                                    </h3>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activePrice ? 'rotate-180' : 'rotate-0'"
                                                    >
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all duration-[350ms] filter-content ease-[cubic-bezier (0.5,0,0,1.25)]"
                                                    :class="activePrice ? 'hide' : ''"
                                                >
                                                    <div class="mt-4">
                                                        <div
                                                            class="pr-[18px] pl-[7px]"
                                                        >
                                                            <div
                                                                class="priceSlider"
                                                                wire:ignore
                                                            ></div>
                                                        </div>
                                                        <div
                                                            class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold slider-info"
                                                        >
                                                            <span
                                                                class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                                            >
                                                                {{ $filterPrices ? (int) $filterPrices[0] : 0 }}
                                                            </span>
                                                            <span
                                                                class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]"
                                                            >
                                                                {{ $filterPrices ? (int) $filterPrices[1] : $maxPrice }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                                            ></div>
                                            @php
                                                $isDestinationAvailable = false;
                                                if (isset($params)) {
                                                    $isDestinationAvailable = in_array("destination", array_keys($params));
                                                }
                                            @endphp

                                            <div
                                                class="filter-item"
                                                x-data="{
                                                    activeDestination: {{ $isDestinationAvailable ? "false" : "true" }},
                                                }"
                                            >
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDestination = !activeDestination"
                                                >
                                                    <h3
                                                        class="filter-item__title"
                                                    >
                                                        Destination
                                                    </h3>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDestination ? 'rotate-180' : 'rotate-0'"
                                                    >
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all duration-[350ms] filter-content ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeDestination ? 'hide' : ''"
                                                >
                                                    <div class="mt-4 space-y-6">
                                                        @if (count($destinations))
                                                            @foreach ($destinations as $destination)
                                                                <div
                                                                    class="flex items-center justify-between"
                                                                >
                                                                    <div
                                                                        class="inline-flex items-center"
                                                                    >
                                                                        <span
                                                                            class="inline-flex items-center"
                                                                        >
                                                                            <input
                                                                                class="hidden simple-checkbox"
                                                                                wire:model.live="parentFilterDestinations"
                                                                                value="{{ $destination->id }}"
                                                                                type="checkbox"
                                                                                id="{{ $destination->slug }}-mobile"
                                                                            />
                                                                            <label
                                                                                for="{{ $destination->slug }}-mobile"
                                                                                class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                                            ></label>
                                                                        </span>
                                                                        <label
                                                                            for="{{ $destination->slug }}-mobile"
                                                                            class="ml-3 text-tc_sm cursor-pointer"
                                                                        >
                                                                            {{ $destination->name }}
                                                                        </label>
                                                                    </div>
                                                                    <span
                                                                        class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                                                    >
                                                                        {{
                                                                            $destination->parentTripsCount +
                                                                                $destination->childDestinations->sum("trips_count")
                                                                        }}
                                                                    </span>
                                                                </div>
                                                                @if (isset($destination->childDestinations))
                                                                    @foreach ($destination->childDestinations as $childDestination)
                                                                        <div
                                                                            class="pl-3"
                                                                        >
                                                                            <div
                                                                                class="flex items-center justify-between"
                                                                            >
                                                                                <div
                                                                                    class="inline-flex items-center"
                                                                                >
                                                                                    <span
                                                                                        class="inline-flex items-center"
                                                                                    >
                                                                                        <input
                                                                                            wire:model.live="filterDestinations"
                                                                                            value="{{ $childDestination->id }}"
                                                                                            class="hidden simple-checkbox"
                                                                                            type="checkbox"
                                                                                            id="{{ $childDestination->slug }}-mobile"
                                                                                        />
                                                                                        <label
                                                                                            for="{{ $childDestination->slug }}-mobile"
                                                                                            class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                                                        ></label>
                                                                                    </span>
                                                                                    <label
                                                                                        for="{{ $childDestination->slug }}-mobile"
                                                                                        class="ml-3 text-tc_sm cursor-pointer"
                                                                                    >
                                                                                        {{ $childDestination->name }}
                                                                                    </label>
                                                                                </div>
                                                                                <span
                                                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                                                                >
                                                                                    {{ $childDestination->trips_count }}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                                            ></div>
                                            @php
                                                $isActivityAvailable = false;
                                                if (isset($params)) {
                                                    $isActivityAvailable = in_array("activity", array_keys($params));
                                                }
                                            @endphp

                                            <div
                                                class="filter-item"
                                                x-data="{
                                                    activeActivities: {{ $isActivityAvailable ? "false" : "true" }},
                                                }"
                                            >
                                                <div
                                                    class="flex items-center justify-between cursor-pointer"
                                                    x-on:click="activeActivities = !activeActivities"
                                                >
                                                    <h3
                                                        class="filter-item__title"
                                                    >
                                                        Activities
                                                    </h3>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeActivities ? 'rotate-180' : 'rotate-0'"
                                                    >
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeActivities ? 'hide' : ''"
                                                >
                                                    <div class="mt-4 space-y-6">
                                                        @foreach ($activities as $activity)
                                                            <div
                                                                class="flex items-center justify-between"
                                                            >
                                                                <div
                                                                    class="inline-flex items-center"
                                                                >
                                                                    <span
                                                                        class="inline-flex items-center"
                                                                    >
                                                                        <input
                                                                            class="hidden simple-checkbox"
                                                                            wire:model.live="filterActivities"
                                                                            value="{{ $activity->id }}"
                                                                            type="checkbox"
                                                                            id="{{ $activity->slug }}-mobile"
                                                                        />
                                                                        <label
                                                                            for="{{ $activity->slug }}-mobile"
                                                                            class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                                        ></label>
                                                                    </span>
                                                                    <label
                                                                        for="{{ $activity->slug }}-mobile"
                                                                        class="ml-3 text-tc_sm cursor-pointer"
                                                                    >
                                                                        {{ $activity->name }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                                                >
                                                                    {{ $activity->trips_count }}
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                                            ></div>
                                            @php
                                                $isDepartureDateAvailable = false;
                                                if (isset($params)) {
                                                    $isDepartureDateAvailable = in_array("date", array_keys($params));
                                                }
                                            @endphp

                                            <div
                                                class="filter-item"
                                                x-data="{
                                                    activeDate: {{ $isDepartureDateAvailable ? "false" : "true" }},
                                                }"
                                            >
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDate = !activeDate"
                                                >
                                                    <h3
                                                        class="filter-item__title"
                                                    >
                                                        Dates
                                                    </h3>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDate ? 'rotate-180' : 'rotate-0'"
                                                    >
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all text-tc_sm filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeDate ? 'hide' : ''"
                                                >
                                                    <ul class="mt-4 space-y-6">
                                                        @foreach ($monthLists as $key => $month)
                                                            <li
                                                                class="flex gap-3 items-center"
                                                            >
                                                                <input
                                                                    type="radio"
                                                                    name="payment_type"
                                                                    id="{{ $month["date"] }}"
                                                                    value="{{ $month["date"] }}"
                                                                    class="h-4 w-4 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI openInput"
                                                                />

                                                                <label
                                                                    class="cursor-pointer"
                                                                    for="{{ $month["date"] }}"
                                                                >
                                                                    {{ $key }}
                                                                </label>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                            <div
                                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                                            ></div>
                                            <div
                                                class="filter-item"
                                                x-data="{ activeDifficulty: true }"
                                            >
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDifficulty = !activeDifficulty"
                                                >
                                                    <h3
                                                        class="filter-item__title"
                                                    >
                                                        Difficulty Level
                                                    </h3>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDifficulty ? 'rotate-180' : 'rotate-0'"
                                                    >
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeDifficulty ? 'hide' : ''"
                                                >
                                                    <div class="mt-4 space-y-6">
                                                        @foreach ($difficultyLevels as $difficultyLevel)
                                                            <div
                                                                class="flex items-center justify-between"
                                                            >
                                                                <div
                                                                    class="inline-flex items-center"
                                                                >
                                                                    <span
                                                                        class="inline-flex items-center"
                                                                    >
                                                                        <input
                                                                            class="hidden simple-checkbox"
                                                                            type="checkbox"
                                                                            wire:model.live="filterDifficultyLevels"
                                                                            value="{{ $difficultyLevel->id }}"
                                                                            id="{{ $difficultyLevel->slug }}-mobile"
                                                                        />
                                                                        <label
                                                                            for="{{ $difficultyLevel->slug }}-mobile"
                                                                            class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                                                        ></label>
                                                                    </span>
                                                                    <label
                                                                        for="{{ $difficultyLevel->slug }}-mobile"
                                                                        class="ml-3 text-tc_sm cursor-pointer"
                                                                    >
                                                                        {{ $difficultyLevel->title }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]"
                                                                >
                                                                    {{ $difficultyLevel->trips_count }}
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($trips->total() > 0)
                                <select
                                    wire:change="setSorting($event.target.value)"
                                    aria-label="trip sorting"
                                    class="sass-ui text-tc_xs border border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded-xl block lg:hidden max-w-[260px]"
                                >
                                    <option
                                        value="created_at,desc"
                                        {{ $sorting === "created_at,desc" ? "selected" : "" }}
                                    >
                                        Latest
                                    </option>
                                    <option
                                        value="name,asc"
                                        {{ $sorting === "name,asc" ? "selected" : "" }}
                                    >
                                        A-Z
                                    </option>
                                    <option
                                        value="name,desc"
                                        {{ $sorting === "name,desc" ? "selected" : "" }}
                                    >
                                        Z-A
                                    </option>
                                </select>
                            @endif
                        </div>
                    </div>
                    <div
                        class="max-[1200px]:bg-primary-10 max-[1200px]:px-5 max-[1200px]:py-4"
                    >
                        <p
                            class="text-center lg:text-left text-tc_sm lg:mt-6 mt-4 tour-found"
                        >
                            {{ $trips->total() }}
                            tour{{ $trips->total() > 1 ? "s" : "" }} found
                        </p>
                        @if ($trips->total() > 0)
                            <div
                                class="mt-4 space-y-6 shadow-2 tour-list-wrapper bg-[rgb(var(--white-color))] py-6 rounded-3xl"
                            >
                                @foreach ($trips as $index=> $trip)
                                    <div
                                        class="bg-[rgb(var(--white-color))] tour-list-item"
                                    >
                                        <div class="px-6">
                                            <div
                                                class="flex md:flex-row flex-col gap-6"
                                            >
                                                <div
                                                    class="relative md:max-w-[321px] w-full"
                                                >
                                                    @if ($trip->galleries->count() > 0)
                                                        <div
                                                            id="carouselExampleCaptions{{ $trip->id }}"
                                                            class="relative slider-wrapper group z-[1] overflow-hidden"
                                                            data-te-carousel-init
                                                            data-te-ride="false"
                                                        >
                                                            <!--Carousel indicators-->
                                                            @if ($trip->galleries->count() > 1)
                                                                <div
                                                                    class="absolute bottom-0 left-0 right-0 z-[2] mx-[15%] mb-4 flex list-none justify-center flex-wrap p-0"
                                                                    data-te-carousel-indicators
                                                                >
                                                                    @foreach ($trip->galleries as $image)
                                                                        <button
                                                                            type="button"
                                                                            data-te-target="#carouselExampleCaptions{{ $trip->id }}"
                                                                            data-te-slide-to="{{ $loop->index }}"
                                                                            data-te-carousel-active
                                                                            class="mx-[3px] box-content rounded-full h-3 w-3 flex-initial cursor-pointer bg-[#ffffff] hover:opacity-100 opacity-60 bg-clip-padding p-0 -indent-[999px] transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none"
                                                                            aria-current="{{ $loop->index < 1 ? "true" : "false" }}"
                                                                            aria-label="Slide {{ $loop->index + 1 }}"
                                                                        ></button>
                                                                    @endforeach
                                                                </div>
                                                            @endif

                                                            {{-- overflow-hidden rounded-2xl pt-[75%] w-full h-full --}}
                                                            <!--Carousel items-->
                                                            <div
                                                                class="relative w-full overflow-hidden after:clear-both after:block after:content-['']"
                                                            >
                                                                @foreach ($trip->galleries as $image)
                                                                    <div
                                                                        class="relative rounded-2xl float-left -mr-[100%] w-full !transform-none {{ $loop->index > 0 ? "opacity-0" : "" }} transition-opacity duration-[600ms] ease-in-out motion-reduce:transition-none"
                                                                        {{ $loop->index < 1 ? "data-te-carousel-active" : "" }}
                                                                        data-te-carousel-fade
                                                                        data-te-carousel-item
                                                                    >
                                                                        <figure
                                                                            class="overflow-hidden rounded-2xl pt-[81%] w-full h-full"
                                                                        >
                                                                            @if((\Agent::isMobile() && $index > 0) || (\Agent::isDesktop() && $index > 1))
                                                                                <img
                                                                                    loading="lazy"
                                                                                    src="{{ \Agent::isMobile() &&  $image->mobile_thumbnail ? $image->mobile_thumbnail : Storage::url(DIRECTORY_SEPARATOR . storageOrigin("gallery", $trip->user_id) . DIRECTORY_SEPARATOR . $image->image) }}"
                                                                                    class="rounded-2xl top-0 left-0 absolute align-top h-full object-cover block w-full"
                                                                                    alt="{{ $image->alt_text }}"
                                                                                    width="{{ $image->width }}"
                                                                                    height="{{ $image->height }}"
                                                                                />
                                                                            @else
                                                                                <img
                                                                                    src="{{ \Agent::isMobile() &&  $image->mobile_thumbnail ? $image->mobile_thumbnail : Storage::url(DIRECTORY_SEPARATOR . storageOrigin("gallery", $trip->user_id) . DIRECTORY_SEPARATOR . $image->image) }}"
                                                                                    class="rounded-2xl top-0 left-0 absolute align-top h-full object-cover block w-full"
                                                                                    alt="{{ $image->alt_text }}"
                                                                                    width="{{ $image->width }}"
                                                                                    height="{{ $image->height }}"
                                                                                />
                                                                            @endif
                                                                        </figure>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                            @if ($trip->galleries->count() > 1)
                                                                <!--Carousel controls - prev item-->
                                                                <button
                                                                    class="absolute outline-none bottom-0 btn-prev opacity-0 -translate-x-14 group-hover:opacity-100 group-hover:translate-x-0 left-0 top-0 z-[1] flex w-[15%] text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:outline-none focus:no-underline focus:outline-none motion-reduce:transition-none"
                                                                    type="button"
                                                                    data-te-target="#carouselExampleCaptions{{ $trip->id }}"
                                                                    data-te-slide="prev"
                                                                >
                                                                    <span
                                                                        class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full -rotate-90"
                                                                    >
                                                                        <x-svgs.ChevronDownSvg />
                                                                    </span>
                                                                    <span
                                                                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"
                                                                    >
                                                                        Previous
                                                                    </span>
                                                                </button>
                                                                <!--Carousel controls - next item-->
                                                                <button
                                                                    class="absolute outline-none bottom-0 btn-next opacity-0 translate-x-14 group-hover:opacity-100 group-hover:translate-x-0 right-0 text-[rgb(var(--base-color-100)] hover:text-[rgb(var(--primary-color-100))] top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center !bg-transparent transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:opacity-90 hover:outline-none focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
                                                                    type="button"
                                                                    data-te-target="#carouselExampleCaptions{{ $trip->id }}"
                                                                    data-te-slide="next"
                                                                >
                                                                    <span
                                                                        class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full rotate-90"
                                                                    >
                                                                        <x-svgs.ChevronDownSvg />
                                                                    </span>
                                                                    <span
                                                                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"
                                                                    >
                                                                        Next
                                                                    </span>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    {{-- Placeholder Image --}}
                                                    @if ($trip->galleries->count() < 1)
                                                        <div
                                                            class="bg-[rgba(var(--primary-color-100),0.2)] image-fallback aspect-video rounded-2xl align-top h-full object-cover block w-full"
                                                        ></div>
                                                    @endif

                                                    @if ($trip->defaultPrice !== null)
                                                        <span
                                                            class="z-[2] absolute top-[20px] price-badge font-semibold -left-[9px] text-[rgb(var(--white-color))] text-center text-[14px] inline-block rounded-bl-[8px]"
                                                        >
                                                            <span
                                                                class="-top-[7px] left-0 absolute -z-[1] block border-[5px] rounded-full border-[#B44828] before:box-content"
                                                            ></span>
                                                            <span
                                                                class="bg-[#FF754C] max-w-[79px] w-full px-[8px] py-[4px] rounded-r-[8px] rounded-bl-[8px] inline-block"
                                                            >
                                                                <span
                                                                    x-text="
                                                                        calculateSavingPercentage(
                                                                            {{ $trip->defaultPrice->crossed_price }},
                                                                            {{ $trip->defaultPrice->selling_price }},
                                                                        )
                                                                    "
                                                                ></span>
                                                                % Off
                                                            </span>
                                                        </span>
                                                    @endif
                                                </div>

                                                <div
                                                    class="md:max-w-[340px] flex-1"
                                                >
                                                    <h3
                                                        class="text-tc_2xl tour-title"
                                                    >
                                                        <a
                                                            href="{{ "/$seoTripSlug/$trip->slug/" }}"
                                                            class="hover:text-[rgb(var(--primary-color-100))]"
                                                        >
                                                            {{ $trip->name }}
                                                        </a>
                                                    </h3>
                                                    {{--
                                                        <div class="flex gap-2 items-center mt-2">
                                                        <strong class="  font-semibold">4.9</strong>
                                                        <span class="inline-block text-[#FBB040]">
                                                        <StarSvg />
                                                        </span>
                                                        <span>(12 reviews)</span>
                                                        </div>
                                                    --}}
                                                    <div
                                                        class="mt-2 text-tc_sm line-clamp-2 description"
                                                    >
                                                        <x-single-editor-description
                                                            :content="$trip->description"
                                                        />
                                                    </div>
                                                    <div class="space-y-2 mt-4">
                                                        @if ($trip->destinations->count() > 0)
                                                            <x-destinations-comma-separated
                                                                :showLabel="true"
                                                                :destinations="$trip->destinations"
                                                                :$seoDestinationSlug
                                                                :tripId="$trip->id"
                                                                :showMore="false"
                                                                :class="'text-tc_xs'"
                                                                :key="'destinations-' . $trip->id"
                                                            />
                                                        @endif

                                                        @if ($trip->activities->count() > 0)
                                                            <x-activities-comma-separated
                                                                :activities="$trip->activities"
                                                                :seoActivitySlug="$seoActivitySlug"
                                                                :tripId="$trip->id"
                                                                :showMore="false"
                                                                :key="'activities-' . $trip->id"
                                                            />
                                                        @endif

                                                        @if ($trip->difficultyLevel)
                                                            <div
                                                                class="flex max-[767px]:justify-between"
                                                            >
                                                                <strong
                                                                    class="font-semibold flex-[0_0_110px] text-tc_xs"
                                                                >
                                                                    Difficulty:
                                                                </strong>

                                                                <span
                                                                    class="inline-flex gap-2 text-tc_xs"
                                                                >
                                                                    {{ $trip->difficultyLevel->title }}
                                                                    @if ($trip->difficultyLevel->description)
                                                                        <span
                                                                            class="cursor-pointer text-[rgb(var(--base-color-50))] group relative"
                                                                        >
                                                                            <x-svgs.TooltipSvg />
                                                                            <span
                                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                                            >
                                                                                <span
                                                                                    class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-base-90"
                                                                                ></span>
                                                                                <span>
                                                                                    {{ $trip->difficultyLevel->description }}
                                                                                </span>
                                                                            </span>
                                                                        </span>
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        @endif

                                                        @if ($trip->age_range)
                                                            <div
                                                                class="flex max-[767px]:justify-between text-tc_xs"
                                                            >
                                                                <strong
                                                                    class="font-semibold flex-[0_0_110px]"
                                                                >
                                                                    Age Range:
                                                                </strong>
                                                                <span>
                                                                    {{ implode("-", $trip->age_range) }}
                                                                    years
                                                                </span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div
                                                    class="md:max-w-[211px] w-full"
                                                >
                                                    @if ($trip->defaultPrice)
                                                        <div
                                                            class="flex justify-between gap-6 tour-price"
                                                        >
                                                            <div class="flex-1">
                                                                <p
                                                                    class="text-tc_xs"
                                                                >
                                                                    Price/day
                                                                </p>
                                                                <strong
                                                                    class="text-tc_sm"
                                                                >
                                                                    @if ($trip->defaultPrice !== null && $trip->duration_value_day)
                                                                            {{ $currency }}{{
                                                                                ceil(
                                                                                    $trip->defaultPrice->selling_price /
                                                                                        $trip->duration_value_day,
                                                                                )
                                                                            }}
                                                                    @endif
                                                                </strong>
                                                                <p
                                                                    class="mt-2 text-tc_xs"
                                                                >
                                                                    {{ $trip->duration_type }}{{ $trip->duration_value_day > 1 ? "s" : "" }}
                                                                </p>
                                                                <strong
                                                                    class="font-semibold text-tc_sm"
                                                                >
                                                                    {{ $trip->duration_value_day }}
                                                                </strong>
                                                            </div>
                                                            <div
                                                                class="md:max-w-[116px] md:w-full md:text-right"
                                                            >
                                                                <p
                                                                    class="text-tc_xs"
                                                                >
                                                                    From
                                                                    <del
                                                                        class="text-[#DE2D2D]"
                                                                    >
                                                                        @if ($trip->defaultPrice !== null)
                                                                                {{ $currency }}{{ $trip->defaultPrice->crossed_price }}
                                                                        @endif
                                                                    </del>
                                                                </p>
                                                                <strong
                                                                    class="text-tc_xl"
                                                                >
                                                                    @if ($trip->defaultPrice !== null)
                                                                            {{ $currency }}{{ $trip->defaultPrice->selling_price }}
                                                                    @endif
                                                                </strong>
                                                                <p
                                                                    class="text-tc_xxs"
                                                                >
                                                                    You save
                                                                    @if ($trip->defaultPrice !== null)
                                                                            {{ $currency }}{{ $trip->defaultPrice->crossed_price - $trip->defaultPrice->selling_price }}
                                                                    @endif
                                                                </p>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <x-button
                                                        class="mt-4 block py-2.5 tour-btn text-center"
                                                        link="true"
                                                        href='{{ "/$seoTripSlug/$trip->slug/" }}'
                                                    >
                                                        View Details
                                                    </x-button>
                                                    @php
                                                        $nextDepartures = $trip->nextDepartures();
                                                    @endphp

                                                    @if ($nextDepartures && ! empty($nextDepartures))
                                                        <div class="mt-2">
                                                            <span
                                                                class="text-tc_xs leading-[1.71] text-[rgb(var(--base-color-100))]"
                                                            >
                                                                Next Departures
                                                            </span>
                                                            <ul
                                                                class="list-none"
                                                            >
                                                                @foreach ($nextDepartures as $nextDeparture)
                                                                    <li
                                                                        class="text-tc_xs leading-[1.71] pl-1.5"
                                                                    >
                                                                        <span
                                                                            class="inline-block text-secondary-100 pr-1.5"
                                                                        >
                                                                            <x-svgs.CheckedSmallSvg />
                                                                        </span>
                                                                        {{ $nextDeparture["start"]["arrange"] }}
                                                                        <span
                                                                            class="italic"
                                                                        >
                                                                            ({{ $nextDeparture["available"] }}
                                                                            seats
                                                                            available)
                                                                        </span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @if (! $loop->last)
                                            <div
                                                class="border-dashed border-b border-[rgb(var(--base-color-30))] mt-6"
                                            ></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-8 pagination">
                                {{ $trips->onEachSide(1)->links("livewire.pagination") }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push("scripts")
    <script src="{{ asset("noUiSlider/dist/nouislider.min.js") }}"></script>
    <script>
        const filter = {
            init: function () {
                const mobileFilterToggle = document.querySelector(
                    '.mobile-filter-toggle',
                );
                const removemMobileFilter = document.querySelector(
                    '.remove-mobile-filter',
                );
                mobileFilterToggle.addEventListener('click', () => {
                    this.showMobileFilter(mobileFilterToggle);
                });
                removemMobileFilter.addEventListener('click', () => {
                    this.removeMobileFilter(removemMobileFilter);
                });
            },
            showMobileFilter: function (mobileFilterToggle) {
                const mobileFilterContent =
                    mobileFilterToggle.nextElementSibling;
                mobileFilterContent.classList.remove('translate-x-full');
                mobileFilterContent.classList.add('translate-x-0');
            },
            removeMobileFilter: function (removemMobileFilter) {
                const mobileFilterContent =
                    removemMobileFilter.parentElement.closest(
                        '.mobile-filter-content',
                    );
                mobileFilterContent.classList.remove('translate-x-0');
                mobileFilterContent.classList.add('translate-x-full');
            },
            handleFilter: function () {
                setTimeout(() => {
                    function isFilterTab(parent, child) {
                        let node = child.parentNode;
                        while (node != null) {
                            if (node === parent) {
                                return true;
                            }
                            node = node.parentNode;
                        }
                        return false;
                    }
                }, 1000);
                // filterToggles = document.querySelectorAll('.filter-toggle');
                // filterToggles.forEach(filterToggle => {
                //     const filterContentWrapper = filterToggle.nextElementSibling;
                //     filterContentWrapper.dataset.clientHeight = `${filterContentWrapper.clientHeight}px`;
                //     let filterContentHeight = filterContentWrapper.dataset.clientHeight;
                //     filterContentWrapper.style.height = filterContentHeight;

                //     filterToggle.addEventListener('click', () => {
                //         const parentElement = filterToggle.parentElement;
                //         const filterContentWrapper = filterToggle.nextElementSibling;
                //         if (parentElement.classList.contains('active')) {
                //             filterContentWrapper.dataset.clientHeight =
                //                 `${filterContentWrapper.clientHeight}px`;
                //             filterContentWrapper.style.maxHeight = `0px`;
                //             parentElement.classList.remove('active');
                //             return;
                //         }
                //         filterContentWrapper.style.maxHeight = filterContentHeight;
                //         parentElement.classList.add('active');
                //         return;
                //     });
                // });
            },
        };

        filter.init();
        filter.handleFilter();

        // Duration noUiSlider
        const durationSliders = document.querySelectorAll('.durationSlider');
        durationSliders.forEach(function (durationSlider) {
            noUiSlider.create(durationSlider, {
                start: [0, {{ $durations->last() }}],
                step: 1,
                connect: true,
                // tooltips: {
                //     to: function(value) {
                //         return parseInt(value);
                //     }
                // },
                range: {
                    min: 0,
                    max: {{ $durations->last() }},
                },
            });
            durationSlider.noUiSlider.on('set', setFilterDurations);
        });

        function setFilterDurations(
            values,
            handle,
            unencoded,
            tap,
            positions,
            noUiSlider,
        ) {
            Livewire.dispatch('set-filter-durations', {
                filterDurations: values,
            });
        }

        // Price noUiSlider
        const priceSliders = document.querySelectorAll('.priceSlider');
        priceSliders.forEach(function (priceSlider) {
            noUiSlider.create(priceSlider, {
                start: [0, {{ $maxPrice }}],
                step: 50,
                connect: true,
                range: {
                    min: 0,
                    max: {{ $maxPrice ?? 0 }},
                },
            });
            priceSlider.noUiSlider.on('set', setFilterPrices);
        });

        function setFilterPrices(
            values,
            handle,
            unencoded,
            tap,
            positions,
            noUiSlider,
        ) {
            Livewire.dispatch('set-filter-prices', {
                filterPrices: values,
            });
        }

        function calculateSavingPercentage(firstPrice, SecondPrice) {
            if (firstPrice && SecondPrice) {
                return Math.ceil(
                    ((firstPrice - SecondPrice) / firstPrice) * 100,
                );
            }
            return 0;
        }

        function clearFilters() {
            durationSliders.forEach(function (durationSlider) {
                durationSlider.noUiSlider.reset();
            });
            priceSliders.forEach(function (priceSlider) {
                priceSlider.noUiSlider.reset();
            });
            Livewire.dispatch('clear-filters');
        }
    </script>
@endpush
