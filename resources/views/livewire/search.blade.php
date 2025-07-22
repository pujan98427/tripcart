    @section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => ucwords($title)])
@endsection

@assets
    <link rel="stylesheet" href="{{ asset('noUiSlider/dist/nouislider.min.css') }}" />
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

        /* .noUi-target .noUi-handle:after,
        .noUi-handle:before {
            display: none;
        } */

        .noUi-handle {
            cursor: grab;
            background: var(--slider-handle-bg, #fff) !important;
            border: 0px !important;
            border-radius: 9999px;
            height: var(--slider-handle-height, 16px) !important;
            transition: outline 0.2s ease-in-out ;
            /* right: calc(var(--slider-handle-width, 16px)/2*-1);
                                                    top: calc((var(--slider-handle-height, 16px) - var(--slider-height, 6px))/2*-1 + -1px); */
            width: var(--slider-handle-width, 16px) !important;
        }
        .noUi-handle::before {
            all: unset;
            content: "" !important;
            position: absolute;
            inset: 0;
            width:0px;
            height:0px;
            outline:1px solid rgba(var(--primary-color-100),1);
            height: var(--slider-handle-width, 16px) ;
            width: var(--slider-handle-width, 16px);
            transition: box-shadow 0.2s ease;
            border-radius: 50%;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;

        }
        .noUi-handle::after {
            all: unset;
            content: "" !important;
            position: absolute;
            inset: 0;
            width:0px;
            height:0px;
            box-shadow:0 0 0 0 rgba(var(--primary-color-100),0.2);
            height: var(--slider-handle-width, 16px) ;
            width: var(--slider-handle-width, 16px);
            transition: box-shadow 0.2s ease;
            border-radius: 50%;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);

        }
        .noUi-handle:hover::before {
           outline-width:2px !important;
           outline-color:rgb(var(--primary-color-90)) !important;
        }
        .noUi-handle:hover::after {
            box-shadow: 0 0 0 7px rgba(var(--primary-color-100),0.2);
        }

        .noUi-handle .noUi-active {
            cursor: grabbing;
        }

        .carousel-indicator {
            transform: scale(0.75);
        }

        .carousel-indicator[aria-current="true"] {
            transform: scale(1);
        }
        .description.editor-content h1 {
            font-size: clamp(1.556em, 1vw + 1.25em, 1.778em) !important;
        }

        .description.editor-content h2 {
            font-size: clamp(1.333em, 1vw + 1em, 1.556em) !important;
        }

        .description.editor-content h3 {
            font-size: clamp(1.222em, 1vw + 0.75em, 1.333em) !important;
        }

        .description.editor-content h4 {
            font-size: clamp(1.12em, 1vw + 0.75em, 1.223em) !important;
        }

        .description.editor-content h5 {
            font-size: clamp(1em, 2vw + 0.5em, 1.111em) !important;
        }

        .description.editor-content h6 {
            font-size: 1em !important;
        }
    </style>
    @stack('styles')
@endassets

<div>
    <div class="border-b border-[rgb(var(--base-color-30))]">
        @livewire('header')
    </div>
    <div class="">
        <div class="container-1320 mx-auto">
            {{-- @if ($breadcrumb_settings['enabled']) --}}
            {{--
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
            --}}
            {{-- @endif --}}
        </div>
        <div class="lg:max-w-[1352px] lg:px-4 lg:mx-auto trip-search-container">
            <div class="mt-6 flex flex-col lg:flex-row gap-10">
                <div class="flex-[0_0_313px] hidden min-[1201px]:block mb-8 md:mb-12 trip-search-filter">
                    <div
                        class="rounded-[32px] px-6 py-8 border border-[rgb(var(--base-color-20))] shadow-6 filter-bar">
                        <div class="flex justify-between items-center">
                            <strong class="text-tc_xl font-semibold filter-title text-[rgb(var(--base-color-100))]">
                                {{ $translations['Sort & Filter'] }}
                            </strong>

                            <div>
                                <button onclick="clearFilters()" area-label="clear filters"
                                    class="underline-offset-4 clear-btn font-normal text-tc_sm !bg-white hover:underline-offset-[6px] underline !text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90">
                                    {{ $translations['Clear all'] }}
                                </button>
                            </div>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        @php
                            $isDurationAvailable = 'false';
                            if (isset($params)) {
                                $isDurationAvailable = in_array('startDuration', array_keys($params))
                                    ? 'true'
                                    : 'false';
                            }
                        @endphp

                        <div class="filter-item" x-data="{
                            activeDuration: {{ $isDurationAvailable }},
                        }" x-cloak>
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDuration = !activeDuration; $nextTick(() => checkFilterBarHeight())">
                                <strong
                                    class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">{{ $translations['Duration'] }}</strong>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDuration ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="transition-all filter-content "
                                x-show="activeDuration" x-cloak x-transition:enter="transition-all duration-300 ease-out"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-[10000px]"
                                x-transition:leave="transition-all duration-150 ease-in"
                                x-transition:leave-start="opacity-100 max-h-[10000px]"
                                x-transition:leave-end="opacity-0 max-h-0">
                                <ul class="mt-4 date-list-wrapper space-y-6">
                                    <div class="mt-4">
                                        <div class="duration-section">
                                            <div class="pr-[18px] pl-[7px]">
                                                <div class="durationSlider"  wire:ignore></div>
                                            </div>
                                            <div
                                                class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold slider-info">
                                                <span
                                                    class="py-1 px-2 least-duration border border-[rgb(var(--base-color-20))] rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                    {{ $filterDurations ? (int) $filterDurations[0] : 0 }}
                                                </span>
                                                <span
                                                    class="py-1 border max-duration px-2 rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                    {{ $filterDurations ? (int) $filterDurations[1] : $durations->last() }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </ul>
                            </div>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        @php
                            $isDateAvailable = 'false';
                            if (isset($params)) {
                                $isDateAvailable = in_array('date', array_keys($params)) ? 'true' : 'false';
                            }
                        @endphp

                        <div class="filter-item" x-data="{ activeDate: {{ $isDateAvailable }} }" x-cloak>
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDate = !activeDate; $nextTick(() => checkFilterBarHeight())">
                                <strong
                                    class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">{{ $translations['Dates'] }}</strong>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDate ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="overflow-hidden transition-all text-tc_sm filter-content  ease-[cubic-bezier(0.5,0,0,1.25)]"
                                x-show="activeDate" x-cloak x-transition:enter="transition-all duration-300 ease-out"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-[10000px]"
                                x-transition:leave="transition-all duration-150 ease-in"
                                x-transition:leave-start="opacity-100 max-h-[10000px]"
                                x-transition:leave-end="opacity-0 max-h-0">
                                <ul class="mt-4 date-list-wrapper space-y-6">
                                    @foreach ($monthLists as $key => $month)
                                        <li class="flex gap-3 items-center justify-between">
                                            <label class="inline-flex gap-3 items-center" for="{{ $month['date'] }}">
                                                <span class="relative flex items-center rounded-full cursor-pointer">
                                                    <input type="radio" wire:model.live="filterDates"   type="radio"
                                                        name="filterDate" id="{{ $month['date'] }}"
                                                        value="{{ $month['date'] }}"
                                                        class="peer relative h-5 w-5 cursor-pointer appearance-none openInput rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all duration-300 ease-in-out checked:border-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] " />
                                                    <span
                                                        class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"></span>
                                                </span>
                                                <span class="cursor-pointer">
                                                    {{ $key }}
                                                </span>
                                            </label>
                                            <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                {{ $month['count'] }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        @php
                            $isPriceAvailable = 'false';
                            if (isset($params)) {
                                $isPriceAvailable = in_array('minPrice', array_keys($params)) ? 'true' : 'false';
                            }
                        @endphp

                        <div class="filter-item" x-data="{ activePrice: {{ $isPriceAvailable }} }" x-cloak>
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activePrice = !activePrice; $nextTick(() => checkFilterBarHeight())">
                                <strong
                                    class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">{{ $translations['Price'] }}</strong>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activePrice ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="transition-all  filter-content"
                                x-show="activePrice" x-cloak x-transition:enter="transition-all duration-300 ease-out"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-[10000px]"
                                x-transition:leave="transition-all duration-150 ease-in"
                                x-transition:leave-start="opacity-100 max-h-[10000px]"
                                x-transition:leave-end="opacity-0 max-h-0">
                                <ul class="mt-4 date-list-wrapper space-y-6">
                                    <div class="price-section mt-4">
                                        <div class="pr-[18px] pl-[7px]">
                                            <div class="priceSlider"  wire:ignore></div>
                                        </div>

                                        <?php $minPrice = $minPrice ?? 0;
                                        $maxPrice = $maxPrice ?? 0; ?>

                                        <div
                                            class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold">
                                            <span
                                                class="py-1 px-2 least-price border border-[rgb(var(--base-color-20))] rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                {{ $filterPrices ? (int) $filterPrices[0] : $minPrice }}
                                            </span>
                                            <span
                                                class="py-1 max-price border px-2 rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                {{ $filterPrices ? (int) $filterPrices[1] : (int) $maxPrice }}
                                            </span>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        @php
                            $isDestinationAvailable = 'false';
                            if (isset($params)) {
                                $isDestinationAvailable = in_array('destination', array_keys($params))
                                    ? 'true'
                                    : 'false';
                            }
                        @endphp
                        <div class="filter-item" x-data="{
                            activeDestination: {{ $isDestinationAvailable }},
                        }" x-cloak>
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDestination = !activeDestination; $nextTick(() => checkFilterBarHeight())">
                                <strong
                                    class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">{{ $translations['Destination'] }}</strong>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDestination ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="overflow-hidden filter-content transition-all "
                                x-show="activeDestination" x-cloak x-transition:enter="transition-all duration-300 ease-out"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-[10000px]"
                                x-transition:leave="transition-all duration-150 ease-in"
                                x-transition:leave-start="opacity-100 max-h-[10000px]"
                                x-transition:leave-end="opacity-0 max-h-0">
                                <div class="mt-4 space-y-6 destination-list">
                                    @if (is_countable($destinations) && count($destinations))
                                        @foreach ($destinations as $destination)
                                            <div class="flex items-center justify-between">
                                                <div class="inline-flex items-center">
                                                    <span class="inline-flex items-center">
                                                        <input wire:model.live="parentFilterDestinations"
                                                            value="{{ $destination->id }}"
                                                            class="hidden simple-checkbox" type="checkbox"
                                                            id="{{ $destination->slug }}" />
                                                        <label for="{{ $destination->slug }}"
                                                            class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                    </span>
                                                    <label for="{{ $destination->slug }}"
                                                        class="ml-3 text-tc_sm cursor-pointer">
                                                        {{ $destination->name }}
                                                    </label>
                                                </div>
                                                <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                    {{ $destination->trips_count }}
                                                </span>
                                            </div>
                                            @if (isset($destination->childDestinations))
                                                @foreach ($destination->childDestinations as $childDestination)
                                                    <div class="pl-3">
                                                        <div class="flex items-center justify-between">
                                                            <div class="inline-flex items-center">
                                                                <span class="inline-flex items-center">
                                                                    <input wire:model.live="filterDestinations"
                                                                        value="{{ $childDestination->id }}"
                                                                        class="hidden simple-checkbox" type="checkbox"
                                                                        id="{{ $childDestination->slug }}" />
                                                                    <label for="{{ $childDestination->slug }}"
                                                                        class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer ursor-pointer transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                                </span>
                                                                <label for="{{ $childDestination->slug }}"
                                                                    class="ml-3 text-tc_sm cursor-pointer">
                                                                    {{ $childDestination->name }}
                                                                </label>
                                                            </div>
                                                            <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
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
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        @php
                            $isActivityAvailable = 'false';
                            if (isset($params)) {
                                $isActivityAvailable = in_array('activity', array_keys($params)) ? 'true' : 'false';
                            }
                        @endphp

                        <div class="filter-item" x-data="{
                            activeActivities: {{ $isActivityAvailable }},
                        }">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeActivities = !activeActivities; $nextTick(() => checkFilterBarHeight())">
                                <strong
                                    class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">{{ $translations['Activities'] }}</strong>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeActivities ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="overflow-hidden  filter-content "
                                x-show="activeActivities" x-cloak x-transition:enter="transition-all duration-300 ease-out"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-[10000px]"
                                x-transition:leave="transition-all duration-150 ease-in"
                                x-transition:leave-start="opacity-100 max-h-[10000px]"
                                x-transition:leave-end="opacity-0 max-h-0">
                                <div class="mt-4 space-y-6 activity-list">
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

                                        <div class="flex items-center justify-between">
                                            <div class="inline-flex items-center">
                                                <span class="inline-flex items-center">
                                                    <input class="hidden simple-checkbox" type="checkbox"
                                                        wire:model.live="filterActivities"
                                                        value="{{ $activity->id }}" id="{{ $activity->slug }}" />
                                                    <label for="{{ $activity->slug }}"
                                                        class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                </span>
                                                <label for="{{ $activity->slug }}"
                                                    class="ml-3 text-tc_sm cursor-pointer">
                                                    {{ $activity->name }}
                                                </label>
                                            </div>
                                            <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                {{ $activity->trips_count }}
                                            </span>
                                        </div>
                                    @endforeach

                                    @if ($showAllActivityFilters)
                                        @foreach ($activities->skip(4) as $activity)
                                            <div class="flex items-center justify-between">
                                                <div class="inline-flex items-center">
                                                    <span class="inline-flex items-center">
                                                        <input class="hidden simple-checkbox" type="checkbox"
                                                            wire:model.live="filterActivities"
                                                            value="{{ $activity->id }}"
                                                            id="{{ $activity->slug }}" />
                                                        <label for="{{ $activity->slug }}"
                                                            class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                    </span>
                                                    <label for="{{ $activity->slug }}"
                                                        class="ml-3 text-tc_sm cursor-pointer">
                                                        {{ $activity->name }}
                                                    </label>
                                                </div>
                                                <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                    {{ $activity->trips_count }}
                                                </span>
                                            </div>
                                        @endforeach
                                    @endif

                                    @if ($activities && $activities->count() > 4)
                                        <x-button-primary-blue wire:click="toggleShowAllActivityFilters()"
                                            class="py-[11px] text-tc_xs px-6 w-full mt-6">
                                            {{ $translations[$showAllActivityFiltersText] }}
                                        </x-button-primary-blue>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        @php
                            $isDifficultyAvailable = 'false';
                            if (isset($params)) {
                                $isDifficultyAvailable = in_array('difficulty', array_keys($params)) ? 'true' : 'false';
                            }
                        @endphp
                        <div class="filter-item" x-data="{ activeDifficulty: {{ $isDifficultyAvailable }} }" x-cloak>
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeDifficulty = !activeDifficulty; $nextTick(() => checkFilterBarHeight())">
                                <strong class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                    {{ $translations['Difficulty Level'] }}
                                </strong>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeDifficulty ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="overflow-hidden  filter-content "
                                x-show="activeDifficulty" x-cloak x-transition:enter="transition-all duration-300 ease-out"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-[10000px]"
                                x-transition:leave="transition-all duration-150 ease-in"
                                x-transition:leave-start="opacity-100 max-h-[10000px]"
                                x-transition:leave-end="opacity-0 max-h-0">
                                <div class="mt-4 space-y-6 difficulty-list">
                                    @foreach ($difficultyLevels as $difficultyLevel)
                                        <div class="flex items-center justify-between">
                                            <div class="inline-flex items-center">
                                                <span class="inline-flex items-center">
                                                    <input wire:model.live="filterDifficultyLevels"
                                                        value="{{ $difficultyLevel->id }}"
                                                        class="hidden simple-checkbox" type="checkbox"
                                                        {{ $difficultyLevel->slug == ($params['difficulty'] ?? null) ? 'checked' : '' }}"
                                                        id="{{ $difficultyLevel->slug }}" />
                                                    <label for="{{ $difficultyLevel->slug }}"
                                                        class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                </span>
                                                <label for="{{ $difficultyLevel->slug }}"
                                                    class="ml-3 text-tc_sm cursor-pointer">
                                                    {{ $difficultyLevel->title }}
                                                </label>
                                            </div>
                                            <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                {{ $difficultyLevel->trips_count }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        @foreach($tourCustomFilters as $customFilter)
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        @php
                            $isCustomFilterAvailable = 'false';
                        @endphp
                        <div class="filter-item" x-data="{ activeCustomFilter: {{ $isCustomFilterAvailable }} }" x-cloak>
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                x-on:click="activeCustomFilter = !activeCustomFilter; $nextTick(() => checkFilterBarHeight())">
                                <strong class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                    {{ $customFilter['title'] }}
                                </strong>
                                <span
                                    class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                    :class="activeCustomFilter ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="overflow-hidden  filter-content "
                                x-show="activeCustomFilter" x-cloak x-transition:enter="transition-all duration-300 ease-out"
                                x-transition:enter-start="opacity-0 max-h-0"
                                x-transition:enter-end="opacity-100 max-h-[10000px]"
                                x-transition:leave="transition-all duration-150 ease-in"
                                x-transition:leave-start="opacity-100 max-h-[10000px]"
                                x-transition:leave-end="opacity-0 max-h-0">
                                <div class="mt-4 space-y-6 difficulty-list">
                                    @foreach ($customFilter['subCategories'] as $subCategory)
                                        <div class="flex items-center justify-between">
                                            <div class="inline-flex items-center">
                                                <span class="inline-flex items-center">
                                                    <input wire:model.live="customTourCategoryFilters"
                                                        :key="{{ $subCategory['id'] }}"
                                                        name="custom-tour-categories"
                                                        value="{{ $subCategory['id'] }}"
                                                        class="hidden simple-checkbox" type="checkbox"
                                                        {{ $subCategory['id'] == ($params[$customFilter['slug']] ?? null) ? 'checked' : '' }}"
                                                        id="{{ $subCategory['id'] }}" />
                                                    <label for="{{ $subCategory['id'] }}"
                                                        class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                </span>
                                                <label for="{{ $subCategory['id'] }}"
                                                    class="ml-3 text-tc_sm cursor-pointer">
                                                    {{ $subCategory['title'] }}
                                                </label>
                                            </div>
                                            <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                {{ $subCategory['trips_count'] }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="w-full mb-8 md:mb-12 trip-search-results">
                    <div class="max-[1200px]:px-4 trip-search-results-header">
                        <div class="flex items-center gap-6 justify-between">


                            <div class="relative flex-1">
                                <input type="text"
                                    wire:model.live.debounce.800ms="searchQuery"
                                    placeholder="{{$translations["Search"]}}..."
                                    class="rounded-full bg-[rgb(var(--base-color-20))] text-tc_xs border border-transparent placeholder:text-[rgb(var(--base-color-50))] pr-3.5 pl-[42px] py-3 w-full">
                                <button aria-label="Search"
                                    type="button"
                                    class="admin absolute top-[14px] left-4 text-base-100 hover:text-primary-100"
                                    wire:click="searchByKey"
                                >
                                    <x-svgs.SearchSvg />
                                </button>
                            </div>
                                <select wire:change="setSorting($event.target.value)" aria-label="trip sorting"
                                    class="sass-ui text-tc_xs border border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded hidden min-[1201px]:block max-w-[260px]">
                                    <option value="published_on,desc"
                                        {{ $sorting === 'published_on,desc' ? 'selected' : '' }}>
                                        {{ $translations['Latest'] }}
                                    </option>
                                    <option value="name,asc" {{ $sorting === 'name,asc' ? 'selected' : '' }}>
                                        A-Z
                                    </option>
                                    <option value="name,desc" {{ $sorting === 'name,desc' ? 'selected' : '' }}>
                                        Z-A
                                    </option>
                                </select>

                        </div>
                        <h1 class="text-tc_4xl mt-4 page-title">
                            {{ $title }}
                        </h1>
                        <div class="mt-4 description editor-content">
                            <div id="editorjs"></div>
                            <textarea type="hidden" id="blocks" class="hidden" name="blocks"
                                      hidden>{{ $description ?? '' }}</textarea>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-20))] mt-6"></div>
                        <div class="flex gap-4 min-[1200px]:hidden items-center justify-between py-4">
                            <div class="">
                                <button
                                    class="py-4 mobile-filter-toggle text-center hover:border-[rgb(var(--primary-color-100))]  group hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] rounded-lg border border-[rgb(var(--base-color-30))] gap-2 inline-flex items-center  px-6 text-tc_xs">
                                    <span class="space-y-0.5 text-center">
                                        {{-- <x-svgs.FilterSvg /> --}}
                                        <span
                                            class="block w-5 mx-auto transition-all group-hover:bg-[rgb(var(--white-color))] duration-300 h-0.5 bg-[rgb(var(--base-color-50))] "></span>
                                        <span
                                            class="block w-3 group-hover:w-5 h-0.5 transition-all group-hover:bg-[rgb(var(--white-color))] duration-300 mx-auto bg-[rgb(var(--base-color-50))]"></span>
                                        <span
                                            class="block w-1 group-hover:w-5 h-0.5 transition-all group-hover:bg-[rgb(var(--white-color))] duration-300 mx-auto bg-[rgb(var(--base-color-50))]"></span>
                                    </span>
                                    <span class="hidden sm:block">{{ $translations['Sort & Filter'] }}</span>
                                </button>
                                <div
                                    class="pointer-events-none fixed mobile-filter-content  right-0 top-0  h-full flex max-w-full z-[99999] transition-all ease-in-out duration-300 translate-x-full">
                                    <div class="max-w-md w-screen pointer-events-auto">
                                        <div
                                            class="bg-[rgb(var(--white-color))] pb-9 px-5 shadow-xl h-full small-scroll overflow-y-auto">
                                            <div
                                                class="flex items-center pt-6 justify-between bg-[rgb(var(--white-color))] sticky top-0 z-[999]">
                                                <button
                                                    class="text-[rgb(var(--base-color-50))] remove-mobile-filter hover:[rgb(var(--primary-color-100))]">
                                                    <x-svgs.CrossSvg />
                                                </button>
                                                <strong class=" font-medium filter-title">
                                                    {{ $translations['Sort & Filter'] }}
                                                </strong>
                                                <button onclick="clearFilters()"
                                                    class="underline-offset-4 clear-btn text-tc_sm font-normal hover:underline-offset-[6px] underline text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90">
                                                    {{ $translations['Clear all'] }}
                                                </button>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            @php
                                                $isDurationAvailable = 'false';
                                                if (isset($params)) {
                                                    $isDurationAvailable = in_array(
                                                        'startDuration',
                                                        array_keys($params),
                                                    )
                                                        ? 'true'
                                                        : 'false';
                                                }
                                            @endphp

                                            <div class="filter-item" x-data="{
                                                activeDuration: {{ $isDurationAvailable }},
                                            }">
                                                <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDuration = !activeDuration; $nextTick(() => checkFilterBarHeight())">
                                                    <strong
                                                        class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                                        {{ $translations['Duration'] }}
                                                    </strong>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDuration ? 'rotate-0' : 'rotate-180'">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div class="overflow-hidden filter-content"
                                                    x-show="activeDuration" x-cloak
                                                    x-transition:enter="transition-all duration-300 ease-out"
                                                    x-transition:enter-start="opacity-0 max-h-0"
                                                    x-transition:enter-end="opacity-100 max-h-[10000px]"
                                                    x-transition:leave="transition-all duration-150 ease-in"
                                                    x-transition:leave-start="opacity-100 max-h-[10000px]"
                                                    x-transition:leave-end="opacity-0 max-h-0"
                                                    >
                                                    <div class="mt-4">
                                                        <div class="duration-section">
                                                            <div class="pr-[24px] pl-[13px]">
                                                                <div class="durationSlider"  wire:ignore></div>
                                                            </div>
                                                            <div
                                                                class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold slider-info">
                                                                <span
                                                                    class="py-1 least-duration px-2 border border-[rgb(var(--base-color-20))] rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                                    {{ $filterDurations ? (int) $filterDurations[0] : 0 }}
                                                                </span>
                                                                <span
                                                                    class="py-1 border max-duration px-2 rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                                    {{ $filterDurations ? (int) $filterDurations[1] : $durations->last() }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            @php
                                                $isPriceAvailable = 'false';
                                                if (isset($params)) {
                                                    $isPriceAvailable = in_array('minPrice', array_keys($params))
                                                        ? 'true'
                                                        : 'false';
                                                }
                                            @endphp

                                            <div class="filter-item" x-data="{ activePrice: {{ $isPriceAvailable }} }">
                                                <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activePrice = !activePrice; $nextTick(() => checkFilterBarHeight())">
                                                    <strong
                                                        class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                                        {{ $translations['Price'] }}
                                                    </strong>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activePrice ? 'rotate-0' : 'rotate-180'">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div class="overflow-hidden transition-all duration-300 filter-content ease-[cubic-bezier (0.5,0,0,1.25)]"
                                                    x-show="activePrice" x-cloak

                                                    >
                                                    <div class="price-section mt-4">
                                                        <div class="pr-[24px] pl-[13px]">
                                                            <div class="priceSlider"  wire:ignore></div>
                                                        </div>
                                                        <div
                                                            class="flex gap-1 items-center justify-between mt-4 text-tc_xxs font-semibold slider-info">
                                                            <span
                                                                class="py-1 px-2 least-price border border-[rgb(var(--base-color-20))] rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                                {{ $filterPrices ? (int) $filterPrices[0] : 0 }}
                                                            </span>
                                                            <span
                                                                class="py-1 border max-price px-2 rounded shadow-[0px_12px_16px_-4px_#10182814]">
                                                                {{ $filterPrices ? (int) $filterPrices[1] : $maxPrice }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            @php
                                                $isDestinationAvailable = 'false';
                                                if (isset($params)) {
                                                    $isDestinationAvailable = in_array(
                                                        'destination',
                                                        array_keys($params),
                                                    )
                                                        ? 'true'
                                                        : 'false';
                                                }
                                            @endphp

                                            <div class="filter-item" x-data="{
                                                activeDestination: {{ $isDestinationAvailable }},
                                            }">
                                                <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDestination = !activeDestination; $nextTick(() => checkFilterBarHeight())">
                                                    <strong
                                                        class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                                        {{ $translations['Destination'] }}
                                                    </strong>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDestination ? 'rotate-0' : 'rotate-180'">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div class="overflow-hidden transition-all duration-300 filter-content ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    x-show="activeDestination" x-cloak

                                                    >
                                                    <div class="mt-4 space-y-6 destination-list">
                                                        @if (is_countable($destinations) && count($destinations))
                                                            @foreach ($destinations as $destination)
                                                                <div class="flex items-center justify-between">
                                                                    <div class="inline-flex items-center">
                                                                        <span class="inline-flex items-center">
                                                                            <input class="hidden simple-checkbox"
                                                                                wire:model.live="parentFilterDestinations"
                                                                                value="{{ $destination->id }}"
                                                                                type="checkbox"
                                                                                id="{{ $destination->slug }}-mobile" />
                                                                            <label
                                                                                for="{{ $destination->slug }}-mobile"
                                                                                class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                                        </span>
                                                                        <label for="{{ $destination->slug }}-mobile"
                                                                            class="ml-3 text-tc_sm cursor-pointer">
                                                                            {{ $destination->name }}
                                                                        </label>
                                                                    </div>
                                                                    <span
                                                                        class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                                        {{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }}
                                                                    </span>
                                                                </div>
                                                                @if (isset($destination->childDestinations))
                                                                    @foreach ($destination->childDestinations as $childDestination)
                                                                        <div class="pl-3">
                                                                            <div
                                                                                class="flex items-center justify-between">
                                                                                <div class="inline-flex items-center">
                                                                                    <span
                                                                                        class="inline-flex items-center">
                                                                                        <input
                                                                                            wire:model.live="filterDestinations"
                                                                                            value="{{ $childDestination->id }}"
                                                                                            class="hidden simple-checkbox"
                                                                                            type="checkbox"
                                                                                            id="{{ $childDestination->slug }}-mobile" />
                                                                                        <label
                                                                                            for="{{ $childDestination->slug }}-mobile"
                                                                                            class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))] " ></label>
                                                                                    </span>
                                                                                    <label
                                                                                        for="{{ $childDestination->slug }}-mobile"
                                                                                        class="ml-3 text-tc_sm cursor-pointer">
                                                                                        {{ $childDestination->name }}
                                                                                    </label>
                                                                                </div>
                                                                                <span
                                                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]">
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
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            @php
                                                $isActivityAvailable = 'false';
                                                if (isset($params)) {
                                                    $isActivityAvailable = in_array('activity', array_keys($params))
                                                        ? 'true'
                                                        : 'false';
                                                }
                                            @endphp

                                            <div class="filter-item" x-data="{
                                                activeActivities: {{ $isActivityAvailable }},
                                            }">
                                                <div class="flex items-center justify-between cursor-pointer"
                                                    x-on:click="activeActivities = !activeActivities; $nextTick(() => checkFilterBarHeight())">
                                                    <strong
                                                        class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                                        {{ $translations['Activities'] }}
                                                    </strong>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeActivities ? 'rotate-0' : 'rotate-180'">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div class="overflow-hidden transition-all filter-content "
                                                    x-show="activeActivities" x-cloak

                                                    >
                                                    <div class="mt-4 space-y-6 activities-list">
                                                        @foreach ($activities as $activity)
                                                            <div class="flex items-center justify-between">
                                                                <div class="inline-flex items-center">
                                                                    <span class="inline-flex items-center">
                                                                        <input class="hidden simple-checkbox"
                                                                            wire:model.live="filterActivities"
                                                                            value="{{ $activity->id }}"
                                                                            type="checkbox"
                                                                            id="{{ $activity->slug }}-mobile" />
                                                                        <label for="{{ $activity->slug }}-mobile"
                                                                            class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                                    </span>
                                                                    <label for="{{ $activity->slug }}-mobile"
                                                                        class="ml-3 text-tc_sm cursor-pointer">
                                                                        {{ $activity->name }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                                    {{ $activity->trips_count }}
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            @php
                                                $isDepartureDateAvailable = 'false';
                                                if (isset($params)) {
                                                    $isDepartureDateAvailable = in_array('date', array_keys($params))
                                                        ? 'true'
                                                        : 'false';
                                                }
                                            @endphp

                                            <div class="filter-item" x-data="{
                                                activeDate: {{ $isDepartureDateAvailable }},
                                            }">
                                                <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDate = !activeDate; $nextTick(() => checkFilterBarHeight())">
                                                    <strong
                                                        class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                                        {{ $translations['Dates'] }}
                                                    </strong>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDate ? 'rotate-0' : 'rotate-180'">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div class="overflow-hidden transition-all text-tc_sm filter-content "
                                                    x-show="activeDate" x-cloak

                                                    >
                                                    <ul class="mt-4 space-y-6 date-list">
                                                        @foreach ($monthLists as $key => $month)
                                                            <li class="flex gap-3 items-center justify-between">
                                                                <label class="inline-flex gap-3 items-center" for="{{ $month['date'] }}-mobile">
                                                                    <span class="relative flex items-center rounded-full cursor-pointer">
                                                                        <input type="radio" wire:model.live="filterDates"   type="radio"
                                                                            name="filterDate"   id="{{ $month['date'] }}-mobile"
                                                                            value="{{ $month['date'] }}"
                                                                            class="peer relative h-5 w-5 cursor-pointer appearance-none openInput rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all duration-300 ease-in-out checked:border-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] " />
                                                                        <span
                                                                            class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"></span>
                                                                    </span>
                                                                    <span class="cursor-pointer">
                                                                        {{ $key }}
                                                                    </span>
                                                                </label>
                                                                <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                                    {{ $month['count'] }}
                                                                </span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            @php
                                                $isDifficultyAvailable = 'false';
                                                if (isset($params)) {
                                                    $isDifficultyAvailable = in_array('difficulty', array_keys($params))
                                                        ? 'true'
                                                        : 'false';
                                                }
                                            @endphp
                                            <div class="filter-item" x-data="{ activeDifficulty: {{ $isDifficultyAvailable }} }" x-cloak>
                                                <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDifficulty = !activeDifficulty; $nextTick(() => checkFilterBarHeight())">
                                                    <strong
                                                        class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                                        {{ $translations['Difficulty Level'] }}
                                                    </strong>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeDifficulty ? 'rotate-0' : 'rotate-180'">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div class="overflow-hidden transition-all filter-content "
                                                    x-show="activeDifficulty" x-cloak

                                                    >
                                                    <div class="mt-4 space-y-6 difficulty-list">
                                                        @foreach ($difficultyLevels as $difficultyLevel)
                                                            <div class="flex items-center justify-between">
                                                                <div class="inline-flex items-center">
                                                                    <span class="inline-flex items-center">
                                                                        <input class="hidden simple-checkbox"
                                                                            type="checkbox"
                                                                            wire:model.live="filterDifficultyLevels"
                                                                            value="{{ $difficultyLevel->id }}"
                                                                            id="{{ $difficultyLevel->slug }}-mobile" />
                                                                        <label
                                                                            for="{{ $difficultyLevel->slug }}-mobile"
                                                                            class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                                    </span>
                                                                    <label for="{{ $difficultyLevel->slug }}-mobile"
                                                                        class="ml-3 text-tc_sm cursor-pointer">
                                                                        {{ $difficultyLevel->title }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                                    {{ $difficultyLevel->trips_count }}
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            @foreach($tourCustomFilters as $customFilter)
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            @php
                                                $isCustomFilterAvailable = 'false';
                                            @endphp
                                            <div class="filter-item" x-data="{ activeCustomFilter: {{ $isCustomFilterAvailable }} }" x-cloak>
                                                <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeCustomFilter = !activeCustomFilter; $nextTick(() => checkFilterBarHeight())">
                                                    <strong class="text-[rgb(var(--base-color-100))] font-semibold filter-item__title">
                                                        {{ $customFilter['title'] }}
                                                    </strong>
                                                    <span
                                                        class="text-[rgb(var(--base-color-50))] toggle-button transition duration-300 ease-in-out"
                                                        :class="activeCustomFilter ? 'rotate-0' : 'rotate-180'">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div class="overflow-hidden transition-all filter-content duration-300 ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    x-show="activeCustomFilter" x-cloak x-transition:enter="ease-out duration-300"
                                                    x-transition:enter-start="opacity-0 scale-y-75"
                                                    x-transition:enter-end="opacity-100 scale-y-100"
                                                    x-transition:leave="ease-in duration-200"
                                                    x-transition:leave-start="opacity-100 scale-y-100"
                                                    x-transition:leave-end="opacity-0 scale-y-75">
                                                    <div class="mt-4 space-y-6 difficulty-list">
                                                        @foreach ($customFilter['subCategories'] as $subCategory)
                                                            <div class="flex items-center justify-between">
                                                                <div class="inline-flex items-center">
                                                                    <span class="inline-flex items-center">
                                                                        <input wire:model.live="customTourCategoryFilters"
                                                                            :key="{{ $subCategory['id'] }}"
                                                                            name="custom-tour-categories"
                                                                            value="{{ $subCategory['id'] }}"
                                                                            class="hidden simple-checkbox" type="checkbox"
                                                                            {{ $subCategory['id'] == ($params[$customFilter['slug']] ?? null) ? 'checked' : '' }}"
                                                                            id="{{ $subCategory['id'] }}" />
                                                                        <label for="{{ $subCategory['id'] }}"
                                                                            class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer  transition-all duration-200 ease hover:border-[rgb(var(--primary-color-100))]"></label>
                                                                    </span>
                                                                    <label for="{{ $subCategory['id'] }}"
                                                                        class="ml-3 text-tc_sm cursor-pointer">
                                                                        {{ $subCategory['title'] }}
                                                                    </label>
                                                                </div>
                                                                <span class="text-tc_sm text-[rgb(var(--base-color-50))]">
                                                                    {{ $subCategory['trips_count'] }}
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($trips->total() > 0)
                                <select wire:change="setSorting($event.target.value)" aria-label="trip sorting"
                                    class="sass-ui trip-filter text-tc_xs border border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded-xl block lg:hidden max-w-[260px]">
                                    <option value="published_on,desc"
                                        {{ $sorting === 'published_on,desc' ? 'selected' : '' }}>
                                        {{ $translations['Latest'] }}
                                    </option>
                                    <option value="name,asc" {{ $sorting === 'name,asc' ? 'selected' : '' }}>
                                        A-Z
                                    </option>
                                    <option value="name,desc" {{ $sorting === 'name,desc' ? 'selected' : '' }}>
                                        Z-A
                                    </option>
                                </select>
                            @endif
                        </div>
                    </div>
                    <div class="p-6 space-y-6 shadow-2 rounded-3xl w-full my-6" wire:loading >
                        @for ($i = 0; $i < 4; $i++)
                            <div class=" flex md:flex-row flex-col gap-6 animate-pulse  ">
                                <div class="md:max-w-[321px] rounded-2xl w-full bg-gray-300"></div>
                                <div class="flex-1">
                                    <div class="px-6 py-4">
                                        <div class="h-6 bg-gray-300 mb-2"></div>
                                        <div class="h-4 bg-gray-300 mb-4 w-2/3"></div>
                                        <div class="h-2 bg-gray-200  w-2/4 mb-2 "></div>
                                        <div class="h-2 bg-gray-200  w-1/4 mb-2 "></div>
                                        <div class="h-2 bg-gray-200  w-2/4 mb-2 "></div>
                                        <div class="h-2 bg-gray-200  w-1/4 mb-2 "></div>
                                        <div class="h-2 bg-gray-200  w-2/4 mb-2 "></div>
                                        <div class="h-2 bg-gray-200  w-1/4 mb-4 "></div>
                                        <div class=" flex items-center gap-2 ">
                                            <div class="h-6 rounded-lg bg-gray-300 w-1/6 "></div>
                                            <div class="h-6 rounded-lg bg-gray-300 w-1/6"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                    <div class="max-[1200px]:bg-primary-10 max-[1200px]:px-5 max-[1200px]:py-4" wire:loading.remove  >
                        <p class="text-center lg:text-left text-tc_sm lg:mt-6 mt-4 tour-found">
                            {{ $trips->total() }}
                            {{ $trips->total() > 1 ? $translations['tours'] : $translations['tour'] }}
                        </p>
                        @if ($trips->total() > 0)
                            <div
                                class="mt-4 space-y-6 shadow-2 tour-list-wrapper bg-[rgb(var(--white-color))] md:py-6 py-4 rounded-3xl">
                                @foreach ($trips as $index => $trip)
                                    <div class="bg-[rgb(var(--white-color))] tour-list-item ">
                                        <div class="md:px-6 px-4">
                                            <div class="flex tablet-md:flex-row flex-col gap-6">
                                                <div class="relative tablet-md:max-w-[321px] w-full">
                                                    @if ($trip->tour_label)
                                                        <div class="absolute top-2 right-2 bg-[#FF754C] px-2.5 py-[5px] rounded-full tour-label z-[2] max-w-[calc(100%-120px)]">
                                                            <div
                                                                class="flex items-center gap-1.5 text-center text-[12px] font-semibold text-[rgb(var(--white-color))] leading-3 "
                                                                >
                                                                <span class="flex-shrink-0">
                                                                    <x-svgs.CrownSvg />
                                                                </span>
                                                                <span class="truncate leading-5">{{ $trip->tour_label }}</span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if ($trip->galleries && $trip->galleries->count() > 0)
                                                        <div id="carouselExampleCaptions{{ $trip->id }}"
                                                            class="relative slider-wrapper group z-[1] overflow-hidden"
                                                            data-te-carousel-init data-te-ride="false">
                                                            <!--Carousel indicators-->
                                                            <div class="absolute bottom-0 left-0 right-0 z-[2] mb-4 overflow-clip mx-auto" style="max-width: {{ $trip->galleries->count() < 5 ? $trip->galleries->count() * 18 : 90 }}px;">
                                                                @if ($trip->galleries->count() > 1)
                                                                    <div class="flex list-none justify-start p-0 flex-nowrap transition-transform duration-300 ease-in-out"
                                                                        data-te-carousel-indicators>
                                                                        @foreach ($trip->galleries as $image)
                                                                            <button type="button"
                                                                                data-te-target="#carouselExampleCaptions{{ $trip->id }}"
                                                                                data-te-slide-to="{{ $loop->index }}"
                                                                                data-te-carousel-active
                                                                                class="carousel-indicator m-[3px] flex-shrink-0 box-content rounded-full h-3 w-3 cursor-pointer bg-[#ffffff] hover:opacity-100 opacity-60 bg-clip-padding p-0 -indent-[999px] transition-all duration-300 ease-in motion-reduce:transition-none"
                                                                                aria-current="{{ $loop->index < 1 ? 'true' : 'false' }}"
                                                                                aria-label="Slide {{ $loop->index + 1 }}"></button>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>

                                                            <!--Carousel items-->
                                                            <div
                                                                class="gallery-carousel relative w-full overflow-hidden after:clear-both after:block after:content-['']">
                                                                @foreach ($trip->galleries as $image)
                                                                    <div class="relative rounded-2xl float-left -mr-[100%] w-full !transform-none {{ $loop->index > 0 ? 'opacity-0' : '' }} transition-opacity duration-300 ease-in-out motion-reduce:transition-none"
                                                                        {{ $loop->index < 1 ? 'data-te-carousel-active' : '' }}
                                                                        data-te-carousel-fade data-te-carousel-item>
                                                                        <figure
                                                                            class=" rounded-2xl pt-[81%] size-full img-wrapper">
                                                                            @if ((\Agent::isMobile() && $index > 0) || (\Agent::isDesktop() && $index > 1))
                                                                                <img loading="lazy"
                                                                                    src="{{ $image->mobile_thumbnail ? DIRECTORY_SEPARATOR . $image->mobile_thumbnail : DIRECTORY_SEPARATOR . $image->full_path }}"
                                                                                    class="rounded-2xl top-0 thumbnail left-0 absolute align-top h-full object-cover block w-full"
                                                                                    alt="{{ $image->alt_text }}"
                                                                                    width="{{ $image->width }}"
                                                                                    height="{{ $image->height }}" />
                                                                            @else
                                                                                <img src="{{ $image->mobile_thumbnail ? DIRECTORY_SEPARATOR . $image->mobile_thumbnail : DIRECTORY_SEPARATOR . $image->full_path }}"
                                                                                    class="rounded-2xl thumbnail top-0 left-0 absolute align-top object-cover h-full  block w-full"
                                                                                    alt="{{ $image->alt_text }}"
                                                                                    width="{{ $image->width }}"
                                                                                    height="{{ $image->height }}" />
                                                                            @endif
                                                                        </figure>
                                                                    </div>
                                                                @endforeach
                                                            </div>


                                                            @if ($trip->galleries && $trip->galleries->count() > 1)
                                                                <!--Carousel controls - prev item-->
                                                                <button
                                                                    class="absolute outline-none bottom-0 btn-prev invisible group-hover:visible opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 left-0 top-0 z-[1] flex w-[15%] text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:outline-none focus:no-underline focus:outline-none motion-reduce:transition-none"
                                                                    type="button"
                                                                    data-te-target="#carouselExampleCaptions{{ $trip->id }}"
                                                                    data-te-slide="prev">
                                                                    <span
                                                                        class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full -rotate-90">
                                                                        <x-svgs.ChevronDownSvg />
                                                                    </span>
                                                                    <span
                                                                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">
                                                                        {{ $translations['Previous'] }}
                                                                    </span>
                                                                </button>
                                                                <!--Carousel controls - next item-->
                                                                <button
                                                                    class="absolute outline-none bottom-0 btn-next invisible group-hover:visible opacity-0 translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 right-0 text-[rgb(var(--base-color-100)] hover:text-[rgb(var(--primary-color-100))] top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center !bg-transparent transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:opacity-90 hover:outline-none focus:no-underline  focus:outline-none motion-reduce:transition-none"
                                                                    type="button"
                                                                    data-te-target="#carouselExampleCaptions{{ $trip->id }}"
                                                                    data-te-slide="next">
                                                                    <span
                                                                        class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full rotate-90">
                                                                        <x-svgs.ChevronDownSvg />
                                                                    </span>
                                                                    <span
                                                                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">
                                                                        {{ $translations['Next'] }}
                                                                    </span>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    {{-- Placeholder Image --}}
                                                    @if ($trip->galleries && $trip->galleries->count() < 1)
                                                        <div
                                                            class="bg-[rgba(var(--primary-color-100),0.2)] image-fallback aspect-video rounded-2xl align-top h-full object-cover block w-full">
                                                        </div>
                                                    @endif

                                                    @if ($trip->defaultPrice !== null && $trip->defaultPrice->crossed_price)
                                                        <span
                                                            class=" absolute top-[20px] price-badge font-semibold -left-[7px] text-[rgb(var(--white-color))] text-[12px] inline-block rounded-bl-[8px]
                                                        before:-top-[5px] before:left-0 before:absolute before:-z-[1] before:block before:border-[4px] before:rounded-l-[30px] before:border-[#B44828] before:box-content
                                                        ">
                                                            <span
                                                                class="bg-[#FF754C] w-[7px] h-2 absolute  top-[-2px] left-0
                                                        before:absolute before:top-[-3px] before:left-0  before:z-[2]  before:w-[7px] before:h-[5px] before:rounded-l-[20px] before:bg-[#B44828] before:box-content
                                                        "></span>
                                                            <span
                                                                class="bg-[#FF754C] max-w-[150px] relative z-[1] w-full px-[8px] py-[4px] rounded-r-[8px] rounded-bl-[8px] inline-block">
                                                                <span
                                                                    x-text="
                                                                    calculateSavingPercentage(
                                                                        {{ $trip->defaultPrice->crossed_price }},
                                                                        {{ $trip->defaultPrice->selling_price }},
                                                                    )
                                                                "></span>%
                                                                {{ $translations['Off'] }}
                                                            </span>
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class=" flex-1">
                                                    <h2 class="text-tc_2xl tour-title">
                                                        <a href="{{ "/$seoTripSlug/$trip->slug/" }}"
                                                            aria-label="{{ $trip->name }}"
                                                            class="hover:text-[rgb(var(--primary-color-100))]">
                                                            {{ $trip->name }}
                                                        </a>
                                                    </h2>

                                                    <div class="mt-2 text-tc_sm line-clamp-2 description">
                                                        @if ($trip->excerpt)
                                                            <p>{{ $trip->excerpt }}</p>
                                                        @else
                                                            <x-single-editor-description :content="$trip->description" />
                                                        @endif
                                                    </div>
                                                    <div class="space-y-2 mt-4 trip-meta">
                                                        @if (in_array('destination', $activeTourInfoIn) && $trip->destinations && $trip->destinations->count() > 0 && $show_destination_info)
                                                            <x-destinations-comma-separated :showLabel="true"
                                                                :destinations="$trip->destinations" :$seoDestinationSlug :tripId="$trip->id"
                                                                :showMore="false" :class="'text-tc_xs'" :translations="$translations" :key="'destinations-' . $trip->id" />
                                                        @endif

                                                        @if (in_array('activities', $activeTourInfoIn) && $trip->activities && $trip->activities->count() > 0 && $show_activity_info)
                                                            <x-activities-comma-separated :activities="$trip->activities"
                                                                :seoActivitySlug="$seoActivitySlug" :tripId="$trip->id" :showMore="false"
                                                                :translations="$translations" :key="'activities-' . $trip->id" />
                                                        @endif

                                                        @if (in_array('difficulty', $activeTourInfoIn) && $trip->difficultyLevel && $show_difficulty_level)
                                                            <div
                                                                class="flex max-[991px]:justify-between difficulty-wrapper">
                                                                <strong
                                                                    class="font-semibold flex-[0_0_110px] title text-tc_xs">
                                                                    {{ $translations['Difficulty'] }}:
                                                                </strong>

                                                                <span
                                                                    class="inline-flex difficulty-level gap-2 text-tc_xs">
                                                                        {{ $trip->difficultyLevel->title }}
                                                                    @if ($trip->difficultyLevel->description)
                                                                        <span
                                                                            class="cursor-pointer text-[rgb(var(--base-color-50))] group relative">
                                                                            <x-svgs.TooltipSvg />
                                                                            <span
                                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] max-md:right-[-20px] md:left-1/2 md:-translate-x-1/2 w-max max-w-[320px] sm:max-w-[490px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal text-[14px] md:text-[16px] bottom-[calc(100%_+_20px)] rounded-lg block custom-transition">
                                                                                <span
                                                                                    class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute max-tablet-md:right-[2%] tablet-md:left-1/2 tablet-md:-translate-x-1/2 border-transparent border-t-base-90"></span>
                                                                                <span>
                                                                                    {{ $trip->difficultyLevel->description }}
                                                                                </span>
                                                                            </span>
                                                                        </span>
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        @endif

                                                        @if (in_array('age-range', $activeTourInfoIn) && $trip->age_range && $show_age_range_info)
                                                            <div
                                                                class="flex max-[991px]:justify-between age-range-wrapper text-tc_xs">
                                                                <strong class="font-semibold title flex-[0_0_110px]">
                                                                    {{ $translations['Age Range'] }}:
                                                                </strong>
                                                                <span class="age-range">
                                                                    {{ implode('-', $trip->age_range) }}
                                                                    {{ $translations['years'] }}
                                                                </span>
                                                            </div>
                                                        @endif
                                                        @php
                                                            $groupSize = $trip->prices && count($trip->prices) ? [
                                                                $trip->prices->first()->min_pax??0,
                                                                $trip->prices->first()->max_pax ?: $translations['Unlimited']
                                                            ] : null;
                                                        @endphp
                                                        @if (in_array('group-size', $activeTourInfoIn) && $show_group_size_info && $groupSize)
                                                            <div
                                                                class="flex max-[991px]:justify-between age-range-wrapper text-tc_xs">
                                                                <strong class="font-semibold title flex-[0_0_110px]">
                                                                    {{ $translations['Group Size'] }}:
                                                                </strong>
                                                                <span class="age-range">
                                                                    {{ is_array($groupSize) ? implode('-', $groupSize) : $groupSize }}
                                                                </span>
                                                            </div>
                                                        @endif
                                                        @if ($trip->userTripInfos)
                                                            @foreach ($trip->userTripInfos as $tripInfo)
                                                            <div
                                                                class="flex max-[991px]:justify-between age-range-wrapper text-tc_xs">
                                                                <strong class="font-semibold title flex-[0_0_110px]">
                                                                    {{ $tripInfo->infoable->name }}:
                                                                </strong>
                                                                <span class="age-range">
                                                                    {{ $tripInfo->value }}
                                                                </span>
                                                            </div>
                                                            @endforeach
                                                        @endif
                                                        @if ($trip->customCategory && $trip->customCategory->count() > 0)

                                                            <x-custom-tour-category :categories="$trip->customCategory"  :tripId="$trip->id"  />
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="tablet-md:max-w-[225px] ">
                                                    @if ($trip->defaultPrice && ($trip->duration_value_day || $trip->hours || $trip->minutes))
                                                        <div class="flex justify-between gap-2 tour-price">
                                                            <div class="flex-1">
                                                                @if ($trip->type != 'single day' && $trip->duration_value_day)
                                                                    <p
                                                                        class="text-tc_xs price-per text-[rgb(var(--base-color-100))]">
                                                                        {{ $translations['Price/day'] }}
                                                                    </p>
                                                                    <strong
                                                                        class="text-tc_sm actual-price text-[rgb(var(--base-color-100))] mb-2">
                                                                        @if ($trip->defaultPrice !== null && $trip->duration_value_day)
                                                                        @php $pricePerDay = ($trip->defaultPrice->selling_price / $trip->duration_value_day) @endphp
                                                                        {{ formatCurrency($pricePerDay) }}
                                                                            {{-- {{ $currency }}{{ ceil($trip->defaultPrice->selling_price / $trip->duration_value_day) }} --}}
                                                                        @endif
                                                                    </strong>
                                                                @endif
                                                                <p
                                                                    class="text-tc_xs duration-label text-[rgb(var(--base-color-100))]">
                                                                    @if ($trip->type == 'single day')
                                                                        @if ($trip->hours || $trip->minutes)
                                                                            {{ $translations['Duration'] }}
                                                                        @endif
                                                                    @else
                                                                        @if ($trip->duration_value_day)
                                                                            {{ $trip->duration_value_day > 1 ? $translations['Days'] : $translations['Day'] }}
                                                                        @endif
                                                                    @endif
                                                                </p>
                                                                <p
                                                                    class="font-semibold actual-duration text-tc_sm text-[rgb(var(--base-color-100))]">
                                                                    @if ($trip->type == 'single day')
                                                                        {{ $trip->hours ? "$trip->hours hrs" : '' }}
                                                                        {{ $trip->minutes ? "$trip->minutes min" : '' }}
                                                                    @else
                                                                        {{ $trip->duration_value_day }}
                                                                    @endif
                                                                </p>
                                                            </div>

                                                            <div
                                                                class="tablet-md:max-w-[120px] price-info  tablet-md:text-right">
                                                                @if ($trip->defaultPrice->crossed_price)
                                                                    <p
                                                                        class="text-tc_xs cross-price text-[rgb(var(--base-color-100))]">
                                                                        {{ $translations['From'] }}
                                                                        <del class="text-[#DE2D2D]">
                                                                            @if ($trip->defaultPrice !== null)
                                                                            {{ formatCurrency($trip->defaultPrice->crossed_price) }}
                                                                                {{-- {{ $currency }}{{ $trip->defaultPrice->crossed_price }} --}}
                                                                            @endif
                                                                        </del>
                                                                    </p>
                                                                @endif
                                                                <strong
                                                                    class="text-tc_lg price text-[rgb(var(--base-color-100))]">
                                                                    @if ($trip->defaultPrice !== null)
                                                                        {{ formatCurrency($trip->defaultPrice->selling_price) }}
                                                                        {{-- {{ $currency }}{{ $trip->defaultPrice->selling_price }} --}}
                                                                    @endif
                                                                </strong>
                                                                @if ($trip->defaultPrice->crossed_price)
                                                                    <p
                                                                        class="text-tc_xxs cross-price font-medium text-[rgb(var(--base-color-100))]">
                                                                        {{ $translations['You save'] }}
                                                                        @if ($trip->defaultPrice !== null)
                                                                        {{ formatCurrency($trip->defaultPrice->crossed_price - $trip->defaultPrice->selling_price) }}
                                                                            {{-- {{ $currency }}{{ $trip->defaultPrice->crossed_price - $trip->defaultPrice->selling_price }} --}}
                                                                        @endif
                                                                    </p>
                                                                @endif

                                                            </div>
                                                        </div>
                                                    @endif

                                                    <x-button
                                                        class="mt-4 block view-detail px-6 py-2.5 tour-btn text-center"
                                                        link="true" href='{{ "/$seoTripSlug/$trip->slug/" }}'>
                                                        {{ $translations['View Details'] }}
                                                    </x-button>
                                                    @php
                                                        $nextDepartures = $trip->nextDepartures();
                                                    @endphp

                                                    @if ($nextDepartures && !empty($nextDepartures))
                                                        <div class="mt-2 next-departure">
                                                            <span
                                                                class="text-tc_xs leading-[1.71] text-[rgb(var(--base-color-100))]">
                                                                {{ $translations['Next Departures'] }}
                                                            </span>
                                                            <ul class="list-none departure-list">
                                                                @foreach ($nextDepartures as $nextDeparture)
                                                                    <li class="text-tc_xs leading-[1.71] pl-1.5">
                                                                        <span
                                                                            class="inline-block text-secondary-100 pr-1.5">
                                                                            <x-svgs.CheckedSmallSvg />
                                                                        </span>
                                                                        @php
                                                                            $date_split = explode(
                                                                                ' ',
                                                                                $nextDeparture['start']['arrange'],
                                                                            );
                                                                            $translated_month =
                                                                                $date_split[0] .
                                                                                ' ' .
                                                                                $translations[$date_split[1]];
                                                                        @endphp
                                                                        {{ $translated_month }}
                                                                        <span class="italic">
                                                                            @php
                                                                                $availableSeats = $nextDeparture['available'];
                                                                                $seatLabel = $availableSeats == 1 ? $translations['seat'] : $translations['seats'];
                                                                                $availableSeats .= " $seatLabel " . $translations['available'];
                                                                            @endphp
                                                                            ({{ trim($availableSeats) }})
                                                                        </span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @if (!$loop->last)
                                            <div
                                                class="border-dashed border-b border-[rgb(var(--base-color-30))] mt-6">
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-8 pagination">
                                {{ $trips->onEachSide(1)->links('livewire.pagination') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')

@vite('resources/js/editor.js')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.reInitializeEditor();
    });
</script>

<script>
    (function() {
        let isInitialized = false;
        const roundOffDiscount = parseInt("{{ $roundOffDiscount }}");

        // Add function to check filter bar height
        function checkFilterBarHeight() {
            const filterBar = document.querySelector('.filter-bar');
            if (filterBar) {
                // Get the actual height including margins and padding
                const filterBarHeight = filterBar.getBoundingClientRect().height;
                const windowHeight = window.innerHeight;

                // Add a small buffer (20px) to prevent edge cases
                if (filterBarHeight + 20 < windowHeight) {
                    filterBar.classList.add('sticky', 'top-3');
                } else {
                    filterBar.classList.remove('sticky', 'top-3');
                }
            }
        }

        // Make checkFilterBarHeight available globally
        window.checkFilterBarHeight = function() {
            // Wait for transitions to complete (300ms is the transition duration)
            setTimeout(checkFilterBarHeight, 300);
        };

        // Check on load and resize
        window.addEventListener('load', () => {
            // Wait for all content to load
            setTimeout(checkFilterBarHeight, 500);
        });
        window.addEventListener('resize', () => {
            // Debounce resize event
            clearTimeout(window.resizeTimeout);
            window.resizeTimeout = setTimeout(checkFilterBarHeight, 100);
        });

        window.calculateSavingPercentage = function(firstPrice, SecondPrice) {
            if (firstPrice && SecondPrice) {
                if (roundOffDiscount === 1) {
                    return Math.round(((firstPrice - SecondPrice) / firstPrice) * 100);
                }
                return parseFloat((((firstPrice - SecondPrice) / firstPrice) * 100).toFixed(2));
            }
            return 0;
        };
        // Function to check URL parameters
        function hasFilterParams() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.has('minPrice') ||
                   urlParams.has('maxPrice') ||
                   urlParams.has('startDuration') ||
                   urlParams.has('endDuration');
        }

        // Function to get URL parameter values with defaults
        function getUrlParams() {
            const urlParams = new URLSearchParams(window.location.search);
            return {
                minPrice: parseInt(urlParams.get('minPrice')) || 0,
                maxPrice: parseInt(urlParams.get('maxPrice')) || {{ $maxPrice }},
                startDuration: parseInt(urlParams.get('startDuration')) || 0,
                endDuration: parseInt(urlParams.get('endDuration')) || {{ $durations->last() }}
            };
        }

        function initializeFilters() {
            if (isInitialized) return;

            // First load noUiSlider script
            const script = document.createElement('script');
            script.src = "{{ isDevEnv() ? asset('noUiSlider/dist/nouislider.min.js') :  secure_asset('noUiSlider/dist/nouislider.min.js') }}";

            script.onload = function() {
                isInitialized = true;
                initializeFilterComponents();
            };

            script.onerror = function() {
                console.error('Failed to load noUiSlider');
                isInitialized = false;
            };

            document.head.appendChild(script);
        }

        // Mobile filter functionality - runs immediately
        const filter = {
            init: function() {
                const mobileFilterToggle = document.querySelector('.mobile-filter-toggle');
                const removemMobileFilter = document.querySelector('.remove-mobile-filter');

                if (mobileFilterToggle) {
                    mobileFilterToggle.addEventListener('click', () => {
                        this.showMobileFilter(mobileFilterToggle);
                    });
                }
                if (removemMobileFilter) {
                    removemMobileFilter.addEventListener('click', () => {
                        this.removeMobileFilter(removemMobileFilter);
                    });
                }

                // Add event listener for remove-body-overflow
                Livewire.on('remove-body-overflow', () => {
                    document.body.style.overflow = '';
                });
            },
            showMobileFilter: function(mobileFilterToggle) {
                const mobileFilterContent = mobileFilterToggle.nextElementSibling;
                mobileFilterContent.classList.remove('translate-x-full');
                mobileFilterContent.classList.add('translate-x-0');
                document.body.style.overflow = 'hidden';
            },
            removeMobileFilter: function(removemMobileFilter) {
                const mobileFilterContent = removemMobileFilter.parentElement.closest('.mobile-filter-content');
                mobileFilterContent.classList.remove('translate-x-0');
                mobileFilterContent.classList.add('translate-x-full');
                document.body.style.overflow = '';
            }
        };

        // Initialize mobile filter immediately
        filter.init();

        function initializeFilterComponents() {
            // Get URL parameters if they exist
            const params = getUrlParams();

            try {
                // Initialize Duration Sliders
                const durationSliders = document.querySelectorAll('.durationSlider');
                window.durationSliders = [];

                durationSliders.forEach(function(durationSlider) {
                    const parentElement = durationSlider.closest('.duration-section');
                    const leastDurationElement = parentElement.querySelector('.least-duration');
                    const maxDurationElement = parentElement.querySelector('.max-duration');
                    const maxDuration = {{ $durations->last() }};

                    noUiSlider.create(durationSlider, {
                        start: [params.startDuration, params.endDuration], // Use URL params if available
                        step: 1,
                        connect: true,
                        range: {
                            min: 0,
                            max: maxDuration
                        }
                    });

                    window.durationSliders.push(durationSlider);

                    durationSlider.noUiSlider.on('update', function(values) {
                        if (leastDurationElement) leastDurationElement.textContent = Math.round(values[0]);
                        if (maxDurationElement) maxDurationElement.textContent = Math.round(values[1]);
                    });

                    durationSlider.noUiSlider.on('set', function(values) {
                        Livewire.dispatch('set-filter-durations', { filterDurations: values });
                    });
                });

                // Initialize Price Sliders
                const priceSliders = document.querySelectorAll('.priceSlider');
                window.priceSliders = [];

                priceSliders.forEach(function(priceSlider) {
                    const parentElement = priceSlider.closest('.price-section');
                    const leastPriceElement = parentElement.querySelector('.least-price');
                    const maxPriceElement = parentElement.querySelector('.max-price');
                    const maxPrice = {{ $maxPrice }};

                    noUiSlider.create(priceSlider, {
                        start: [params.minPrice, params.maxPrice], // Use URL params if available
                        step: 50,
                        connect: true,
                        range: {
                            min: 0,
                            max: maxPrice
                        }
                    });

                    window.priceSliders.push(priceSlider);

                    priceSlider.noUiSlider.on('update', function(values) {
                        if (leastPriceElement) leastPriceElement.textContent = Math.round(values[0]);
                        if (maxPriceElement) maxPriceElement.textContent = Math.round(values[1]);
                    });

                    priceSlider.noUiSlider.on('set', function(values) {
                        Livewire.dispatch('set-filter-prices', { filterPrices: values });
                    });
                });
            } catch (error) {
                console.error('Error initializing sliders:', error);
            }

            // Global functions
            window.clearFilters = function() {
                if (window.durationSliders) {
                    window.durationSliders.forEach(slider => slider.noUiSlider.reset());
                }
                if (window.priceSliders) {
                    window.priceSliders.forEach(slider => slider.noUiSlider.reset());
                }
                Livewire.dispatch('clear-filters');
            };

            // Scroll to top functionality
            Livewire.on('scroll-to-top', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Initialize carousels when content changes
            Livewire.on('contentChanged', () => {
                // Use setTimeout to ensure DOM is updated
                setTimeout(() => {
                    initializeCarousels();
                    initializeSliderIndicators();
                }, 100);
            });
        }

        // Check if we should initialize immediately
        if (hasFilterParams()) {
            initializeFilters(); // Initialize immediately if URL has filter parameters
        } else {
            // Initialize on first interaction only if no URL parameters
            const handleInteraction = () => {
                initializeFilters();
                // Remove listeners after first initialization
                ['mousemove', 'click', 'scroll', 'touchstart'].forEach(event => {
                    document.removeEventListener(event, handleInteraction);
                });
            };

            // Add interaction listeners
            ['mousemove', 'click', 'scroll', 'touchstart'].forEach(event => {
                document.addEventListener(event, handleInteraction, { once: true });
            });
        }

        // Initialize carousels
        function initializeCarousels() {
            const carousels = document.querySelectorAll('[data-te-carousel-init]');
            carousels.forEach(carousel => {
                // Check if carousel is already initialized
                if (!carousel.hasAttribute('data-te-carousel-initialized')) {
                    // Initialize the carousel
                    if (typeof initTE !== 'undefined') {
                        initTE({ Carousel });
                    }
                    // Mark as initialized to prevent double initialization
                    carousel.setAttribute('data-te-carousel-initialized', 'true');
                }
            });
        }

        // Slider indicators
        function initializeSliderIndicators() {
            const wrappers = document.querySelectorAll('.slider-wrapper');
            wrappers.forEach(wrapper => {
                updateSliderIndicators(wrapper);
            });
        }

        function updateSliderIndicators(wrapper) {
            const indicatorsToShow = 4;
            const indicatorWidth = 18; // 12px width + 6px margin (3px on each side)

            const indicatorsContainer = wrapper.querySelector('[data-te-carousel-indicators]');
            const indicators = wrapper.querySelectorAll('.carousel-indicator');
            if (!indicatorsContainer || indicators.length <= indicatorsToShow) return;

            let currentActiveIndex = 0;

            function updateIndicatorsPosition(activeIndex) {
                let translateX = 0;
                if (activeIndex == 0) {
                    translateX = 0;
                }
                else if(activeIndex >= Math.floor(indicatorsToShow / 2)) {
                    const centerPosition = Math.floor(indicatorsToShow / 2);
                    const maxTranslate = (indicators.length - indicatorsToShow) * indicatorWidth;

                    if (activeIndex <= indicators.length - Math.ceil(indicatorsToShow / 2)) {
                        translateX = (activeIndex - centerPosition) * indicatorWidth;
                    } else {
                        translateX = maxTranslate;
                    }
                }
                indicatorsContainer.style.transform = `translateX(-${translateX}px)`;
            }

            updateIndicatorsPosition(currentActiveIndex);

            // Listen for carousel slide event (Tailwind Elements events)
            wrapper.addEventListener('slide.te.carousel', (e) => {
                if (e && typeof e.to !== 'undefined') {
                    currentActiveIndex = e.to;
                    updateIndicatorsPosition(currentActiveIndex);
                }
            });

            wrapper.addEventListener('slide.te.carousel', (e) => {
                if (e && typeof e.to !== 'undefined') {
                    currentActiveIndex = e.to;
                    updateIndicatorsPosition(currentActiveIndex);
                }
            });
        }

        initializeSliderIndicators();
        initializeCarousels();
    })();
</script>

<script>
    // Handle browser back button for pagination
    document.addEventListener('livewire:init', () => {
        // Listen for URL updates from Livewire
        Livewire.on('url-updated', (data) => {
            console.log('URL update event received:', data);
            if (data.page) {
                const url = new URL(window.location);
                url.searchParams.set('page', data.page);
                window.history.pushState({}, '', url);
                console.log('URL updated to:', url.toString());
            }
        });

        // Handle browser back/forward button
        window.addEventListener('popstate', (event) => {
            const url = new URL(window.location);
            const page = url.searchParams.get('page');
            
            // If page parameter changed, trigger Livewire update
            if (page) {
                @this.call('gotoPage', parseInt(page));
            } else {
                @this.call('gotoPage', 1);
            }
        });
    });
</script>
@endpush
