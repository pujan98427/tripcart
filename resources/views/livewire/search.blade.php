@section('meta')
    <link rel="canonical" href="{{ url()->current() }}" />
    @if ($seoData)
        <meta name="robots"
              content="{{ $seoData['index']?' index ':'' }}{{ $seoData['no_index']?' noindex ':'' }}{{ $seoData['no_follow']?' nofollow ':'' }}{{ $seoData['no_image_index']?' noimageindex ':'' }}{{ $seoData['no_snippet']?' nosnippet ':'' }}{{ $seoData['no_archive']?' noarchive ':'' }}">
        <meta name="title" content="{{ $seoData['title'] }}" />
        <meta name="description"
              content="{{ $seoData['description'] }}">
        <meta property="og:locale" content="en_US">
        <meta property="og:type" content="website">
    @else
        <meta name="robots" content="follow index">
        <meta name="title" content="{{ $title }}">
        <meta name="description" content="{{ strip_tags(html_entity_decode($decodedDescription))}}">
    @endif
    @if ($seoFacebook)
        <meta property="og:title" content="{{ $seoFacebook['title'] }}">
        <meta property="og:description"
              content="{{ $seoFacebook['description'] }}">
        <meta property="og:site_name" content="{{ env('APP_NAME') }}">
        <meta property="og:image" content="{{$seoFacebook['image'] }}">
    @else
        <meta property="og:title" content="{{ $title }}">
        <meta name="og:description" content="{{ strip_tags(html_entity_decode($decodedDescription))}}">
        <meta property="og:site_name" content="{{ env('APP_NAME') }}">
    @endif
    @if ($seoTwitter)
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ url('/') }}">
        <meta property="twitter:title" content="{{ $seoTwitter['title'] }}">
        <meta property="twitter:description"
              content="{{ $seoTwitter['description'] }}">
        <meta property="twitter:image" content="{{ $seoTwitter['image'] }}">
    @else
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ url('/') }}">
        <meta property="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ strip_tags(html_entity_decode($decodedDescription))}}">
    @endif
@endsection
@assets
<link rel="stylesheet" href="{{ asset('noUiSlider/dist/nouislider.css') }}" />
<style>
    .noUi-target {
        --range-height: 8px;
        --range-radius: 4px;
        --inner-bg: #E5E5E5;
        --slider-handle-height: 24px;
        --slider-handle-width: 24px;
        --slider-handle-bg box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);
        --slider-handle-border: 1.5px solid var(--primary-color, #2A85FF);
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
        background: var(--primary-color, #2A85FF);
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
@livewire("show-master")
@endassets

{{-- @extends('layouts.master') --}}
@section('title')
{{ $title }}
@endsection
<div>
    <div class="border-b border-[rgb(var(--base-color-30))]">
        @livewire('header', ['navigations' => $navigations])
    </div>
    <div class="">
        <div class="container-1320 mx-auto">
            {{-- @if ($breadcrumb_settings['enabled']) --}}
            {{--
            <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" /> --}}
            {{-- @endif --}}
        </div>

        <div class="lg:max-w-[1352px] lg:px-4 lg:mx-auto">
            <div class="mt-6  flex flex-col lg:flex-row gap-10 ">
                <div class="flex-[0_0_313px] hidden lg:block mb-8 md:mb-12">
                    <div class=" rounded-[32px] px-6 py-8 border border-[rgb(var(--base-color-20))] shadow-6  sticky top-3">
                        <div class="flex justify-between items-center">
                            <h2 class="text-2xl">
                                Sort & Filter
                            </h2>
                            <div>
                                <button onclick="clearFilters()"
                                        class="underline-offset-4 font-normal !bg-white hover:underline-offset-[6px] underline !text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90">
                                    Clear all
                                </button>
                            </div>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div  x-data="{ activeDuration: false }">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer" x-on:click="activeDuration = !activeDuration">
                                <h3 class="text-lg">Duration</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]" :class="activeDuration ? 'hide' : ''"
                                 >
                                <div class="mt-4 ">
                                    <div class="">
                                        <div class="pr-[18px] pl-[7px]">
                                            <div class="durationSlider" wire:ignore></div>
                                        </div>
                                        <div class=" flex gap-1 items-center justify-between mt-4 text-xs font-semibold text-base-80 ">
                                            <span class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterDurations ? (int)$filterDurations[0] : 0 }}</span>
                                            <span class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterDurations ? (int)$filterDurations[1] : $durations->last() }}</span>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div  x-data="{ activePrice: false }">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer" x-on:click="activePrice = !activePrice">
                                <h3 class="text-lg">Price</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] filter-content"
                            :class="activePrice ? 'hide' : ''"
                                 >
                                <div class="mt-4 ">
                                    <div class="pr-[18px] pl-[7px]">
                                        <div class="priceSlider" wire:ignore></div>
                                    </div>
                                    <div class=" flex gap-1 items-center justify-between mt-4 text-xs font-semibold text-base-80 ">
                                        <span class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterPrices ? (int)$filterPrices[0] : 0 }}</span>
                                        <span class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterPrices ? (int)$filterPrices[1] : $maxPrice }}</span>

                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div x-data="{ activeDestination: false }">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                 x-on:click="activeDestination = !activeDestination">
                                <h3 class="text-lg">Destination</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="overflow-hidden filter-content transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeDestination ? 'hide' : ''">
                                <div class="mt-4 space-y-6 ">

                                    @if (count($destinations))
                                        @foreach ($destinations as $destination)
                                            <div class="flex items-center justify-between">
                                                <div class="inline-flex items-center">
                                                    <span class="inline-flex items-center">
                                                        <input wire:model.live="parentFilterDestinations"
                                                               value="{{ $destination->id }}"
                                                               class="hidden simple-checkbox" type="checkbox"
                                                               id="{{ $destination->slug }}" />
                                                        <label for="{{ $destination->slug }}"
                                                               class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                    </span>
                                                    <label for="{{ $destination->slug }}"
                                                           class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                        {{ $destination->name }}
                                                    </label>
                                                </div>
                                                <span class="text-[rgb(var(--base-color-50))]">
                                                    {{ $destination->trips_count }}
                                                    {{-- {{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }} --}}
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
                                                                           class="hidden simple-checkbox"
                                                                           type="checkbox"
                                                                           id="{{ $childDestination->slug }}" />
                                                                    <label for="{{ $childDestination->slug }}"
                                                                           class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                                </span>
                                                                <label for="{{ $childDestination->slug }}"
                                                                       class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                    {{ $childDestination->name }}
                                                                </label>
                                                            </div>
                                                            <span
                                                                class="text-[rgb(var(--base-color-50))]">{{ $childDestination->trips_count }}</span>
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
                        <div x-data="{ activeActivities: false }">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                 x-on:click="activeActivities = !activeActivities">
                                <h3 class="text-lg">Activities</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class=" overflow-hidden transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeActivities ? 'hide' : ''">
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
                                        <div class="flex items-center justify-between">
                                            <div class="inline-flex items-center">
                                                <span class="inline-flex items-center">
                                                    <input class="hidden simple-checkbox" type="checkbox"
                                                           wire:model.live="filterActivities"
                                                           value="{{ $activity->id }}"
                                                           id="{{ $activity->slug }}" />
                                                    <label for="{{ $activity->slug }}"
                                                           class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                </span>
                                                <label for="{{ $activity->slug }}"
                                                       class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                    {{ $activity->name }}
                                                </label>
                                            </div>
                                            <span class="text-[rgb(var(--base-color-50))]">{{ $activity->trips_count }}</span>
                                        </div>
                                    @endforeach

                                    @if ($showAllActivityFilters)
                                        @foreach ($activities->skip(4) as $activity)
                                            <div class="flex items-center justify-between">
                                                <div class="inline-flex items-center">
                                                    <span class="inline-flex items-center">
                                                        <input class="hidden simple-checkbox" type="checkbox"
                                                               wire:model.live="filterActivities"
                                                               value="{{ $activity->id }}" id="{{ $activity->slug }}" />
                                                        <label for="{{ $activity->slug }}"
                                                               class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                    </span>
                                                    <label for="{{ $activity->slug }}"
                                                           class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                        {{ $activity->name }}
                                                    </label>
                                                </div>
                                                <span class="text-[rgb(var(--base-color-50))]">{{ $activity->trips_count }}</span>
                                            </div>
                                        @endforeach
                                    @endif

                                    @if ($activities->count() > 4)
                                        <x-button-primary-blue wire:click="toggleShowAllActivityFilters()"
                                                               class="py-[7px] px-6 w-full mt-6">
                                            {{ $showAllActivityFiltersText }}
                                        </x-button-primary-blue>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div x-data="{ activeDifficulty: false }">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer"
                                 x-on:click="activeDifficulty = !activeDifficulty">
                                <h3 class="text-lg">Difficulty Level</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class=" overflow-hidden transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                :class="activeDifficulty ? 'hide' : ''">
                                <div class="mt-4 space-y-6">
                                    @foreach ($difficultyLevels as $difficultyLevel)
                                        <div class="flex items-center justify-between">
                                            <div class="inline-flex items-center">
                                                <span class="inline-flex items-center">
                                                    <input wire:model.live="filterDifficultyLevels"
                                                           value="{{ $difficultyLevel->id }}"
                                                           class="hidden simple-checkbox" type="checkbox"
                                                           id="{{ $difficultyLevel->slug }}" />
                                                    <label for="{{ $difficultyLevel->slug }}"
                                                           class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                </span>
                                                <label for="{{ $difficultyLevel->slug }}"
                                                       class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                    {{ $difficultyLevel->title }}
                                                </label>
                                            </div>
                                            <span class="text-[rgb(var(--base-color-50))]">{{ $difficultyLevel->trips_count }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full mb-8 md:mb-12">
                    <div class="max-[1024px]:px-4 ">
                        <div class="flex items-center justify-between">
                            <h1 class="text-5xl">{{ $title }}</h1>
                            @if ($trips->total() > 0)
                                <select wire:change="setSorting($event.target.value)"
                                        class="sass-ui text-sm border border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded-xl hidden lg:block   max-w-[260px]">
                                    <option value="created_at,desc"
                                        {{ $sorting === 'created_at,desc' ? 'selected' : '' }}>
                                        Latest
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
                        <div class="mt-2 line-clamp-2">
                            <x-single-editor-description :content="$description" />
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-20))] mt-6"></div>
                        <div class="flex gap-4 lg:hidden items-center justify-between py-4">
                            <div class="">
                                <button
                                    class="py-[11px] mobile-filter-toggle hover:border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] rounded-lg border border-[rgb(var(--base-color-30))] gap-2 inline-flex  px-6  text-sm">
                                    <span>
                                        <x-svgs.FilterSvg />
                                    </span>Filter
                                </button>
                                <div
                                    class="pointer-events-none fixed mobile-filter-content inset-y-0 right-0 flex max-w-full z-[99999] transition-all ease-in-out duration-300 translate-x-full ">
                                    <div class="max-w-md w-screen pointer-events-auto ">
                                        <div class="bg-[rgb(var(--white-color))] pb-9 px-5 shadow-xl h-full small-scroll overflow-y-auto">
                                            <div
                                                class="flex items-center pt-9 justify-between bg-[rgb(var(--white-color))] sticky top-0 z-[999]">
                                                <button class="text-[rgb(var(--base-color-50))] remove-mobile-filter hover:text-[rgb(var(--base-color-100))]">
                                                    <x-svgs.CrossSvg />
                                                </button>
                                                <h2 class="text-lg font-medium">Sort & Filter</h2>
                                                <button onclick="clearFilters()"
                                                        class="underline-offset-4 font-normal hover:underline-offset-[6px] underline text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90">
                                                    Clear all
                                                </button>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            <div x-data="{ activeDuration: false }" >
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDuration = !activeDuration"
                                                >
                                                    <h3 class="text-lg">Duration</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] " :class="activeDuration ? 'hide' : ''"
                                                    >
                                                    <div class="mt-4  ">
                                                        <div class="">
                                                            <div class="pr-[18px] pl-[7px]">
                                                                <div class="durationSlider" wire:ignore></div>

                                                            </div>
                                                            <div class=" flex gap-1 items-center justify-between mt-4 text-xs font-semibold text-base-80 ">
                                                                <span class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterDurations ? (int)$filterDurations[0] : 0 }}</span>
                                                                <span class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterDurations ? (int)$filterDurations[1] : $durations->last() }}</span>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>


                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            <div x-data="{ activePrice: false }">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activePrice = !activePrice">
                                                    <h3 class="text-lg">Price</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms]  filter-content  ease-[cubic-bezier (0.5,0,0,1.25)]"
                                                    :class="activePrice ? 'hide' : ''"
                                                    >
                                                    <div class="mt-4 ">
                                                        <div class="pr-[18px] pl-[7px]">
                                                            <div class="priceSlider" wire:ignore></div>
                                                        </div>
                                                        <div class=" flex gap-1 items-center justify-between mt-4 text-xs font-semibold text-base-80 ">
                                                            <span class="py-1 px-2 border border-[rgb(var(--base-color-20))] rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterPrices ? (int)$filterPrices[0] : 0 }}</span>
                                                            <span class="py-1 border px-2 rounded-lg shadow-[0px_12px_16px_-4px_#10182814]">{{ $filterPrices ? (int)$filterPrices[1] : $maxPrice }}</span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            <div x-data="{ activeDestination: false }">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDestination = !activeDestination">
                                                    <h3 class="text-lg">Destination</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all duration-[350ms]   filter-content ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeDestination ? 'hide' : ''">
                                                    <div class="mt-4 space-y-6 ">

                                                        @if (count($destinations))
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
                                                                                class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                                        </span>
                                                                        <label for="{{ $destination->slug }}-mobile"
                                                                               class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                            {{ $destination->name }}
                                                                        </label>
                                                                    </div>
                                                                    <span
                                                                        class="text-[rgb(var(--base-color-50))]">{{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }}</span>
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
                                                                                            class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                                                    </span>
                                                                                    <label
                                                                                        for="{{ $childDestination->slug }}-mobile"
                                                                                        class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                                        {{ $childDestination->name }}
                                                                                    </label>
                                                                                </div>
                                                                                <span
                                                                                    class="text-[rgb(var(--base-color-50))]">{{ $childDestination->trips_count }}</span>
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
                                            <div x-data="{ activeActivities: false }">
                                                <div
                                                    class="flex items-center justify-between cursor-pointer"
                                                    x-on:click="activeActivities = !activeActivities">
                                                    <h3 class="text-lg">Activities</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all  filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeActivities ? 'hide' : ''">
                                                    <div class="mt-4 space-y-6">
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
                                                                               class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                                    </span>
                                                                    <label for="{{ $activity->slug }}-mobile"
                                                                           class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                        {{ $activity->name }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-[rgb(var(--base-color-50))]">{{ $activity->trips_count }}</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            <div x-data="{ activeDifficulty: false }">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer"
                                                    x-on:click="activeDifficulty = !activeDifficulty">
                                                    <h3 class="text-lg">Difficulty Level</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all filter-content duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    :class="activeDifficulty ? 'hide' : ''">
                                                    <div class="mt-4 space-y-6">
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
                                                                            class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                                    </span>
                                                                    <label for="{{ $difficultyLevel->slug }}-mobile"
                                                                           class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                        {{ $difficultyLevel->title }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-[rgb(var(--base-color-50))]">{{ $difficultyLevel->trips_count }}</span>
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
                                <select wire:change="setSorting($event.target.value)"
                                        class="sass-ui text-sm border border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded-xl block lg:hidden   max-w-[260px]">
                                    <option value="created_at,desc"
                                        {{ $sorting === 'created_at,desc' ? 'selected' : '' }}>
                                        Latest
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
                    <div class="max-[1024px]:bg-primary-10 max-[1024px]:px-5 max-[1024px]:py-4">
                        <p class="text-center lg:text-left lg: mt-6 mt-4 ">{{ $trips->total() }}
                            tour{{ $trips->total() > 1 ? 's' : '' }} found</p>
                        @if ($trips->total() > 0)
                            <div class="mt-4 space-y-6 shadow-2  bg-[rgb(var(--white-color))] py-6 rounded-3xl ">
                                @foreach ($trips as $trip)
                                    <div class="bg-[rgb(var(--white-color))]">
                                        <div class="px-6 ">
                                            <div class="flex md:flex-row flex-col gap-6">
                                                <div class="relative md:max-w-[321px] w-full z-[1]">
                                                    @if ($trip->galleries->count() >1)
                                                        <div
                                                            id="carouselExampleCaptions{{$trip->id}}"
                                                            class="relative "
                                                            data-te-carousel-init
                                                            data-te-ride="carousel">

                                                            <!--Carousel indicators-->
                                                                <div
                                                                    class="absolute bottom-0 left-0 right-0 z-[2] mx-[15%]
                                                                    mb-4 flex list-none justify-center p-0"
                                                                    data-te-carousel-indicators>
                                                                    @foreach ($trip->galleries as $image)
                                                                        <button
                                                                            type="button"
                                                                            data-te-target="#carouselExampleCaptions{{$trip->id}}"
                                                                            data-te-slide-to="{{$loop->index}}"
                                                                            data-te-carousel-active
                                                                            class="mx-[3px] box-content rounded-full h-3 w-3 flex-initial cursor-pointer  bg-[#ffffff] hover:opacity-100 opacity-60  bg-clip-padding p-0 -indent-[999px]  transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none "
                                                                            aria-current="{{  ($loop->index < 1) ? "true" : "false"}}"
                                                                            aria-label="Slide {{ $loop->index+1 }}"></button>
                                                                    @endforeach
                                                                </div>
                                                            {{-- overflow-hidden rounded-2xl  pt-[75%] w-full h-full  --}}
                                                            <!--Carousel items-->
                                                            <div
                                                                class="relative w-full overflow-hidden after:clear-both after:block after:content-['']">
                                                                @foreach ($trip->galleries as $image)
                                                                    <div
                                                                        class="relative rounded-2xl float-left -mr-[100%] {{ ($loop->index > 0) ? "hidden" : "" }} w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"
                                                                        {{ ($loop->index < 1) ? "data-te-carousel-active" : "" }}
                                                                        data-te-carousel-item
                                                                        style="backface-visibility: hidden">
                                                                        <figure
                                                                            class="overflow-hidden rounded-2xl  pt-[75%] w-full h-full">
                                                                            <img
                                                                                src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $trip->user_id . '-gallery' . DIRECTORY_SEPARATOR . $image->image) }}"
                                                                                class="rounded-2xl top-0 left-0 absolute align-top h-full object-cover block w-full"
                                                                                alt="..." />

                                                                        </figure>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                            @if ($trip->galleries->count() >1)
                                                                <!--Carousel controls - prev item-->
                                                                <button
                                                                    class="absolute bottom-0 left-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-[rgb(var(--white-color))] opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-[rgb(var(--white-color))] hover:no-underline hover:opacity-90 !bg-white hover:outline-none focus:text-[rgb(var(--white-color))] focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
                                                                    type="button"
                                                                    data-te-target="#carouselExampleCaptions{{$trip->id}}"
                                                                    data-te-slide="prev">
                                                                    <span class="inline-block h-8 w-8">
                                                                      <svg
                                                                          xmlns="http://www.w3.org/2000/svg"
                                                                          fill="none"
                                                                          viewBox="0 0 24 24"
                                                                          stroke-width="1.5"
                                                                          stroke="currentColor"
                                                                          class="h-6 w-6">
                                                                        <path
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M15.75 19.5L8.25 12l7.5-7.5" />
                                                                      </svg>
                                                                    </span>
                                                                    <span
                                                                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"
                                                                    >Previous</span
                                                                    >
                                                                </button>
                                                                <!--Carousel controls - next item-->
                                                                <button
                                                                    class="!bg-white absolute bottom-0 right-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-[rgb(var(--white-color))] opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-[rgb(var(--white-color))] hover:no-underline hover:opacity-90 hover:outline-none focus:text-[rgb(var(--white-color))] focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
                                                                    type="button"
                                                                    data-te-target="#carouselExampleCaptions{{$trip->id}}"
                                                                    data-te-slide="next">
                                                                    <span class="inline-block h-8 w-8">
                                                                      <svg
                                                                          xmlns="http://www.w3.org/2000/svg"
                                                                          fill="none"
                                                                          viewBox="0 0 24 24"
                                                                          stroke-width="1.5"
                                                                          stroke="currentColor"
                                                                          class="h-6 w-6">
                                                                        <path
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                                                      </svg>
                                                                    </span>
                                                                    <span
                                                                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"
                                                                    >Next</span
                                                                    >
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    {{--       Placeholder Image                                             --}}
                                                    @if($trip->galleries->count() < 1)
                                                        <div class="bg-[rgba(var(--primary-color-100),0.2)] aspect-video rounded-2xl align-top h-full object-cover block w-full">
                                                        </div>
                                                    @endif
                                                    @if ($trip->defaultPrice !== null)
                                                        <span
                                                            class="bg-[#FF754C] absolute top-5 font-semibold -left-1  text-[rgb(var(--white-color))] text-center text-sm inline-block max-w-[79px] px-2 py-1 rounded-r-lg rounded-bl-lg before:content-[''] before:-top-[7px] before:left-0 before:absolute before:-z-[1] before:block before:border-[5px] before:rounded-full before:border-[#B44828] before:box-content">

                                                            <span
                                                                x-text="calculateSavingPercentage({{ $trip->defaultPrice->crossed_price }}, {{ $trip->defaultPrice->selling_price }})">
                                                            </span>% OFF
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="md:max-w-[340px] flex-1">
                                                    <h3 class="text-3xl"><a
                                                            href="{{ '/' . $seoTripSlug . '/' . $trip->slug }}"
                                                            class="hover:text-[rgb(var(--primary-color-100))]">{{ $trip->name }}</a>
                                                    </h3>
                                                    {{-- <div class="flex gap-2 items-center mt-2">
                                                        <strong class="text-lg font-semibold">4.9</strong>
                                                        <span class="inline-block text-[#FBB040]">
                                                            <StarSvg />
                                                        </span>
                                                        <span>(12 reviews)</span>
                                                    </div> --}}
                                                    <div class="mt-2 line-clamp-2">
                                                        <x-single-editor-description :content="$trip->description" />
                                                    </div>
                                                    <div class="space-y-2 mt-4">
                                                        @if ($trip->destinations->count() > 0)
                                                            <x-destinations-comma-separated
                                                                :showLabel="true"
                                                                :destinations="$trip->destinations"
                                                                :$seoDestinationSlug :tripId="$trip->id"
                                                                :showMore="false"
                                                                :key="'destinations-' . $trip->id" />
                                                        @endif

                                                        @if ($trip->activities->count() > 0)
                                                            <x-activities-comma-separated
                                                                :activities="$trip->activities"
                                                                :seoActivitySlug="$seoActivitySlug" :tripId="$trip->id"
                                                                :showMore="false"
                                                                :key="'activities-' . $trip->id" />
                                                        @endif

                                                        @if ($trip->difficultyLevel)
                                                            <div class="flex max-[767px]:justify-between text-sm">
                                                                <strong
                                                                    class="font-semibold flex-[0_0_110px] ">Difficulty:
                                                                </strong>
                                                                <span>{{ $trip->difficultyLevel->title }} </span>
                                                            </div>
                                                        @endif
                                                        @if ($trip->age_range)
                                                            <div class="flex max-[767px]:justify-between text-sm">
                                                                <strong class="font-semibold flex-[0_0_110px] ">Age
                                                                    Range:</strong>
                                                                <span>{{ implode(' - ', $trip->age_range) }} years
                                                                </span>
                                                            </div>
                                                        @endif

                                                    </div>
                                                </div>
                                                <div class="md:max-w-[211px] w-full">
                                                    @if ($trip->defaultPrice)
                                                        <div class="flex justify-between gap-6">
                                                            <div class="  flex-1">
                                                                <p class="text-sm">Price/day</p>
                                                                <strong class=" ">
                                                                    @if ($trip->defaultPrice !== null && $trip->duration_value_day)
                                                                        {{ $currency }}
                                                                        {{ ceil($trip->defaultPrice->selling_price / $trip->duration_value_day) }}
                                                                    @endif
                                                                </strong>
                                                                <p class="mt-2 text-sm">Days</p>
                                                                <strong class="font-semibold">
                                                                    {{ $trip->duration_value_day }}
                                                                </strong>
                                                            </div>
                                                            <div class="md:max-w-[116px] md:w-full md:text-right">
                                                                <p class=" text-sm ">From
                                                                    <del class="text-[#DE2D2D]">
                                                                        @if ($trip->defaultPrice !== null)
                                                                            {{ $currency }}
                                                                            {{ $trip->defaultPrice->crossed_price }}
                                                                        @endif
                                                                    </del>
                                                                </p>
                                                                <strong class="text-2xl ">
                                                                    @if ($trip->defaultPrice !== null)
                                                                        {{ $currency }}
                                                                        {{ $trip->defaultPrice->selling_price }}
                                                                    @endif
                                                                </strong>
                                                                <p class="text-xs">
                                                                    You save
                                                                    @if ($trip->defaultPrice !== null)
                                                                        {{ $currency }}
                                                                        {{ $trip->defaultPrice->crossed_price - $trip->defaultPrice->selling_price }}
                                                                    @endif
                                                                </p>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <a href="{{ '/' . $seoTripSlug . '/' . $trip->slug }}"
                                                       class="mt-4 block w-full text-center py-2.5 group rounded-lg border-2
                                                       text-[rgb(var(--button-font-color))] bg-[rgb(var(--button-bg-color))] border-[rgb(var(--button-border-color))] hover:bg-[rgb(var(--button-hover-bg-color))] hover:text-[rgb(var(--button-hover-font-color))] hover:border-[rgb(var(--button-hover-border-color))] font-medium transition-all
                                                ">
                                                        View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        @if (!$loop->last)
                                            <div class="border-dashed border-b border-[rgb(var(--base-color-30))] mt-6"></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-8">
                                {{ $trips->onEachSide(1)->links('livewire.pagination') }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div>
        <x-footer />
    </div>
</div>
@push('scripts')
    <script src="{{ asset('noUiSlider/dist/nouislider.js') }}"></script>
    <script>
        const filter = {
            init: function() {
                const mobileFilterToggle = document.querySelector('.mobile-filter-toggle');
                const removemMobileFilter = document.querySelector('.remove-mobile-filter');
                mobileFilterToggle.addEventListener('click', () => {
                    this.showMobileFilter(mobileFilterToggle);
                });
                removemMobileFilter.addEventListener('click', () => {
                    this.removeMobileFilter(removemMobileFilter);
                });
            },
            showMobileFilter: function(mobileFilterToggle) {
                const mobileFilterContent = mobileFilterToggle.nextElementSibling;
                mobileFilterContent.classList.remove('translate-x-full');
                mobileFilterContent.classList.add('translate-x-0');
            },
            removeMobileFilter: function(removemMobileFilter) {
                const mobileFilterContent = removemMobileFilter.parentElement.closest('.mobile-filter-content');
                mobileFilterContent.classList.remove('translate-x-0');
                mobileFilterContent.classList.add('translate-x-full');
            },
            handleFilter: function() {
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
            }
        };

        filter.init();
        filter.handleFilter();

        // Duration noUiSlider
        const durationSliders = document.querySelectorAll('.durationSlider');
        durationSliders.forEach(function(durationSlider) {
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
                    'min': 0,
                    'max': {{ $durations->last() }}
                }
            });
            durationSlider.noUiSlider.on('set', setFilterDurations);
        });


        function setFilterDurations(values, handle, unencoded, tap, positions, noUiSlider) {
            Livewire.dispatch('set-filter-durations', {
                filterDurations: values
            });
        }

        // Price noUiSlider
        const priceSliders = document.querySelectorAll('.priceSlider');
        priceSliders.forEach(function(priceSlider) {
            noUiSlider.create(priceSlider, {
                start: [0, {{ $maxPrice }}],
                step: 50,
                connect: true,
                // tooltips: {
                //     to: function(value) {
                //         return parseInt(value);
                //     }
                // },
                range: {
                    'min': 0,
                    'max': {{ $maxPrice }}
                }
            });
            priceSlider.noUiSlider.on('set', setFilterPrices);


        });


        function setFilterPrices(values, handle, unencoded, tap, positions, noUiSlider) {
            Livewire.dispatch('set-filter-prices', {
                filterPrices: values
            });
        }

        function calculateSavingPercentage(firstPrice, SecondPrice) {
            if (firstPrice && SecondPrice) {
                return Math.ceil(((firstPrice - SecondPrice) / firstPrice) * 100);
            }
            return 0;
        }

        function clearFilters() {
            durationSliders.forEach(function(durationSlider) {
                durationSlider.noUiSlider.reset();
            });
            priceSliders.forEach(function(priceSlider) {
                priceSlider.noUiSlider.reset();
            });
            Livewire.dispatch('clear-filters');
        }

    </script>
@endpush
