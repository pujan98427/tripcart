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

    .slider {
        position: absolute !important;
    }

    .glider-dots {
        user-select: none;
    }

    .glider-dot {
        display: block;
        cursor: pointer;
        color: #ccc;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.5);
        width: 12px;
        height: 12px;
        margin: 7px
    }

    .glider-dot:focus,
    .glider-dot:hover {
        background: #fff
    }

    .glider-dot.active {
        background: #fff
    }
</style>
@endassets

{{-- @extends('layouts.master') --}}
@section('title')
    {{ $title }}
@endsection
<div>
    <div class="border-b border-base-30">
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
                    <div class=" rounded-[32px] px-6 py-8 border border-base-20 shadow-6  sticky top-3">
                        <div class="flex justify-between items-center">
                            <h2 class="text-2xl">
                                Sort & Filter
                            </h2>
                            <div>
                                <button onclick="clearFilters()"
                                        class="underline-offset-4 font-normal hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90">
                                    Clear all
                                </button>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Duration</h3>
                                <span class="text-base-50 toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                 style="max-height: max-content;">
                                <div class="mt-4">
                                    <div class="durationSlider" wire:ignore></div>

                                    <div class=" flex gap-1 items-center justify-between mt-3">
                                        {{--
                                        <x-input />

                                        <x-input /> --}}
                                    </div>

                                </div>
                            </div>

                        </div>
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Price</h3>
                                <span class="text-base-50 toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div class="transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                 style="max-height: max-content;">
                                <div class="mt-4">
                                    <div class="min-h-[50px]">
                                        <div class="priceSlider" wire:ignore></div>
                                    </div>

                                    <div class="flex gap-1 items-center justify-between mt-3">
                                        {{--
                                        <x-input /> --}}
                                        {{--
                                        <x-input /> --}}
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Destination</h3>
                                <span class="text-base-50 toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class="overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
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
                                                               class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                    </span>
                                                    <label for="{{ $destination->slug }}"
                                                           class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                        {{ $destination->name }}
                                                    </label>
                                                </div>
                                                <span class="text-base-50">
                                                    {{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }}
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
                                                                           class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                                </span>
                                                                <label for="{{ $childDestination->slug }}"
                                                                       class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                                    {{ $childDestination->name }}
                                                                </label>
                                                            </div>
                                                            <span
                                                                class="text-base-50">{{ $childDestination->trips_count }}</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Activities</h3>
                                <span class="text-base-50 toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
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
                                                           class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                </span>
                                                <label for="{{ $activity->slug }}"
                                                       class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                    {{ $activity->name }}
                                                </label>
                                            </div>
                                            <span class="text-base-50">{{ $activity->trips_count }}</span>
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
                                                               class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                    </span>
                                                    <label for="{{ $activity->slug }}"
                                                           class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                        {{ $activity->name }}
                                                    </label>
                                                </div>
                                                <span class="text-base-50">{{ $activity->trips_count }}</span>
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
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Difficulty Level</h3>
                                <span class="text-base-50 toggle-button">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </div>
                            <div
                                class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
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
                                                           class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                </span>
                                                <label for="{{ $difficultyLevel->slug }}"
                                                       class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                    {{ $difficultyLevel->title }}
                                                </label>
                                            </div>
                                            <span class="text-base-50">{{ $difficultyLevel->trips_count }}</span>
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
                                        class="sass-ui text-sm border border-base-30 pl-4 py-2.5 pr-8 w-full rounded-xl hidden lg:block   max-w-[260px]">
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
                        <div class="border-b border-base-20 mt-6"></div>
                        <div class="flex gap-4 lg:hidden items-center justify-between py-4">
                            <div class="">
                                <button
                                    class="py-[11px] mobile-filter-toggle hover:border-primary-100 hover:bg-primary-100 hover:text-white rounded-lg border border-base-30 gap-2 inline-flex  px-6  text-sm">
                                    <span>
                                        <x-svgs.FilterSvg />
                                    </span>Filter
                                </button>
                                <div
                                    class="pointer-events-none fixed mobile-filter-content inset-y-0 right-0 flex max-w-full z-[99999] transition-all ease-in-out duration-300 translate-x-full ">
                                    <div class="max-w-md w-screen pointer-events-auto ">
                                        <div class="bg-white pb-9 px-5 shadow-xl h-full small-scroll overflow-y-auto">
                                            <div
                                                class="flex items-center pt-9 justify-between bg-white sticky top-0 z-[999]">
                                                <button class="text-base-50 remove-mobile-filter hover:text-base-100">
                                                    <x-svgs.CrossSvg />
                                                </button>
                                                <h2 class="text-lg font-medium">Sort & Filter</h2>
                                                <button onclick="clearFilters()"
                                                        class="underline-offset-4 font-normal hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90">
                                                    Clear all
                                                </button>
                                            </div>
                                            <div class="border-b border-base-30 my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Duration</h3>
                                                    <span class="text-base-50 toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] "
                                                    style="max-height: max-content;">
                                                    <div class="mt-4 pl-3 pr-5 min-h-[50px]">
                                                        <div class="durationSlider " wire:ignore></div>

                                                        <div class="flex gap-1 items-center justify-between mt-3">

                                                            {{--
                                                            <x-input /> --}}

                                                            {{--
                                                            <x-input /> --}}
                                                        </div>

                                                    </div>
                                                </div>


                                            </div>
                                            <div class="border-b border-base-30 my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Price</h3>
                                                    <span class="text-base-50 toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    style="max-height: max-content;">
                                                    <div class="mt-4 pl-3 pr-5">
                                                        <div class="min-h-[50px]">
                                                            <div class="priceSlider" wire:ignore></div>

                                                        </div>
                                                        <div class="flex gap-1 items-center justify-between mt-3">

                                                            {{--
                                                            <x-input /> --}}

                                                            {{--
                                                            <x-input /> --}}
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="border-b border-base-30 my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Destination</h3>
                                                    <span class="text-base-50 toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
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
                                                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                                        </span>
                                                                        <label for="{{ $destination->slug }}-mobile"
                                                                               class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                                            {{ $destination->name }}
                                                                        </label>
                                                                    </div>
                                                                    <span
                                                                        class="text-base-50">{{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }}</span>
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
                                                                                            class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                                                    </span>
                                                                                    <label
                                                                                        for="{{ $childDestination->slug }}-mobile"
                                                                                        class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                                                        {{ $childDestination->name }}
                                                                                    </label>
                                                                                </div>
                                                                                <span
                                                                                    class="text-base-50">{{ $childDestination->trips_count }}</span>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-b border-base-30 my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Activities</h3>
                                                    <span class="text-base-50 toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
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
                                                                               class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                                    </span>
                                                                    <label for="{{ $activity->slug }}-mobile"
                                                                           class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                                        {{ $activity->name }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-base-50">{{ $activity->trips_count }}</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-b border-base-30 my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Difficulty Level</h3>
                                                    <span class="text-base-50 toggle-button">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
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
                                                                            class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                                    </span>
                                                                    <label for="{{ $difficultyLevel->slug }}-mobile"
                                                                           class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                                        {{ $difficultyLevel->title }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-base-50">{{ $difficultyLevel->trips_count }}</span>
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
                                        class="sass-ui text-sm border border-base-30 pl-4 py-2 pr-8 w-full rounded-xl block lg:hidden   max-w-[260px]">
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
                            trip{{ $trips->total() > 1 ? 's' : '' }} found</p>
                        @if ($trips->total() > 0)
                            <div class="mt-4 space-y-6 shadow-2  bg-white py-6 rounded-3xl ">
                                @foreach ($trips as $trip)
                                    <div class="bg-white">
                                        <div class="px-6 ">
                                            <div class="flex md:flex-row flex-col gap-6">
                                                <div class="relative md:max-w-[321px] w-full">
                                                    {{--                                                    <figure--}}
                                                    {{--                                                        class="overflow-hidden rounded-2xl  pt-[75%] w-full  ">--}}
                                                    @if ($trip->galleries->count() >1)
                                                        <div
                                                            id="carouselExampleCaptions{{$trip->id}}"
                                                            class="relative"
                                                            data-te-carousel-init
                                                            data-te-ride="carousel">
                                                            <!--Carousel indicators-->
                                                            <div
                                                                class="absolute bottom-0 left-0 right-0 z-[2] mx-[15%] mb-4 flex list-none justify-center p-0"
                                                                data-te-carousel-indicators>
                                                                @foreach ($trip->galleries as $image)
                                                                    <button
                                                                        type="button"
                                                                        data-te-target="#carouselExampleCaptions{{$trip->id}}"
                                                                        data-te-slide-to="{{ $loop->index }}"
                                                                        {{ $loop->index !== 0 ? "" : "data-te-carousel-active" }}
                                                                        class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-white bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none"
                                                                        aria-current="{{ $loop->index !== 0 ? "false" : "true" }}"
                                                                        aria-label="Slide {{ $loop->index+1 }}"></button>
                                                                @endforeach
                                                            </div>

                                                            <!--Carousel items-->
                                                            <div
                                                                class="relative w-full overflow-hidden after:clear-both after:block after:content-['']">
                                                                <!--First item-->
                                                                @foreach ($trip->galleries as $image)
                                                                    {{--                                                                    <div--}}
                                                                    {{--                                                                        class="relative float-left -mr-[100%] w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"--}}
                                                                    {{--                                                                        {{ $loop->index !== 0 ? "" : "data-te-carousel-active" }}--}}
                                                                    {{--                                                                        data-te-carousel-item--}}
                                                                    {{--                                                                        style="backface-visibility: hidden">--}}

                                                                    {{--                                                                        <img--}}
                                                                    {{--                                                                            src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $trip->user_id . '-gallery' . DIRECTORY_SEPARATOR . $image->image) }}"--}}
                                                                    {{--                                                                            class="block w-full"--}}
                                                                    {{--                                                                            width="321" height="350"--}}
                                                                    {{--                                                                            alt="..." />--}}
                                                                    {{--                                                                    </div>--}}
                                                                    <div
                                                                        class="relative float-left -mr-[100%] w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"
                                                                        {{ $loop->index < 1 ? "data-te-carousel-active" : "" }}
                                                                        data-te-carousel-item
                                                                        style="backface-visibility: hidden">
                                                                        <img
                                                                            src="https://tecdn.b-cdn.net/img/Photos/Slides/img%20({{$loop->index+1}}).jpg"
                                                                            class="block w-full"
                                                                            alt="..." />

                                                                    </div>
                                                                @endforeach

                                                                <!--First item-->
                                                                {{--                                                                <div--}}
                                                                {{--                                                                    class="relative float-left -mr-[100%] w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"--}}
                                                                {{--                                                                    data-te-carousel-active--}}
                                                                {{--                                                                    data-te-carousel-item--}}
                                                                {{--                                                                    style="backface-visibility: hidden">--}}
                                                                {{--                                                                    <img--}}
                                                                {{--                                                                        src="https://tecdn.b-cdn.net/img/Photos/Slides/img%20(15).jpg"--}}
                                                                {{--                                                                        class="block w-full"--}}
                                                                {{--                                                                        alt="..." />--}}

                                                                {{--                                                                </div>--}}
                                                                {{--                                                                <!--Second item-->--}}
                                                                {{--                                                                <div--}}
                                                                {{--                                                                    class="relative float-left -mr-[100%] hidden w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"--}}
                                                                {{--                                                                    data-te-carousel-item--}}
                                                                {{--                                                                    style="backface-visibility: hidden">--}}
                                                                {{--                                                                    <img--}}
                                                                {{--                                                                        src="https://tecdn.b-cdn.net/img/Photos/Slides/img%20(22).jpg"--}}
                                                                {{--                                                                        class="block w-full"--}}
                                                                {{--                                                                        alt="..." />--}}

                                                                {{--                                                                </div>--}}
                                                                {{--                                                                <!--Third item-->--}}
                                                                {{--                                                                <div--}}
                                                                {{--                                                                    class="relative float-left -mr-[100%] hidden w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"--}}
                                                                {{--                                                                    data-te-carousel-item--}}
                                                                {{--                                                                    style="backface-visibility: hidden">--}}
                                                                {{--                                                                    <img--}}
                                                                {{--                                                                        src="https://tecdn.b-cdn.net/img/Photos/Slides/img%20(23).jpg"--}}
                                                                {{--                                                                        class="block w-full"--}}
                                                                {{--                                                                        alt="..." />--}}
                                                                {{--                                                                    --}}
                                                                {{--                                                                </div>--}}

                                                            </div>

                                                            <!--Carousel controls - prev item-->
                                                            <button
                                                                class="absolute bottom-0 left-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-white opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-white hover:no-underline hover:opacity-90 hover:outline-none focus:text-white focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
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
                                                                class="absolute bottom-0 right-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-white opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-white hover:no-underline hover:opacity-90 hover:outline-none focus:text-white focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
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
                                                        </div>
                                                    @endif
                                                    {{--                                                        @if ($trip->galleries->isNotEmpty())--}}
                                                    {{--                                                            <div--}}
                                                    {{--                                                                class="slider absolute top-0  overflow-hidden rounded-2xl  w-full h-full">--}}
                                                    {{--                                                                @foreach ($trip->galleries as $image)--}}
                                                    {{--                                                                    <img--}}
                                                    {{--                                                                        class="rounded-2xl  align-top w-full h-full object-cover"--}}
                                                    {{--                                                                        src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $trip->user_id . '-gallery' . DIRECTORY_SEPARATOR . $image->image) }}"--}}
                                                    {{--                                                                        width="321" height="350" alt="">--}}
                                                    {{--                                                                @endforeach--}}
                                                    {{--                                                            </div>--}}
                                                    {{--                                                        @else--}}
                                                    {{--                                                            <div--}}
                                                    {{--                                                                class="absolute top-0  overflow-hidden rounded-2xl  w-full h-full">--}}
                                                    {{--                                                                <img class="rounded-2xl"--}}
                                                    {{--                                                                     src="https://placehold.co/321x250" alt="">--}}
                                                    {{--                                                            </div>--}}
                                                    {{--                                                        @endif--}}
                                                    {{--                                                        @if ($trip->galleries->isNotEmpty())--}}
                                                    {{--                                                            <span role="tablist"--}}
                                                    {{--                                                                  class="pagination flex flex-wrap justify-center m-0 p-0 absolute bottom-4 w-full"></span>--}}
                                                    {{--                                                            <div--}}
                                                    {{--                                                                class="absolute inset-0  px-4 z-10 flex items-center justify-between">--}}
                                                    {{--                                                                <button--}}
                                                    {{--                                                                    class="slider-prev text-white hover:text-primary-100">--}}
                                                    {{--                                                                    <svg width="8" height="14"--}}
                                                    {{--                                                                         viewBox="0 0 8 14" fill="none"--}}
                                                    {{--                                                                         xmlns="http://www.w3.org/2000/svg">--}}
                                                    {{--                                                                        <path d="M7 13L1 7L7 1" stroke="currentcolor"--}}
                                                    {{--                                                                              stroke-width="2" stroke-linecap="round"--}}
                                                    {{--                                                                              stroke-linejoin="round" />--}}
                                                    {{--                                                                    </svg>--}}
                                                    {{--                                                                </button>--}}
                                                    {{--                                                                <button--}}
                                                    {{--                                                                    class="slider-next text-white hover:text-primary-100">--}}
                                                    {{--                                                                    <svg width="8" height="14"--}}
                                                    {{--                                                                         viewBox="0 0 8 14" fill="none"--}}
                                                    {{--                                                                         xmlns="http://www.w3.org/2000/svg">--}}
                                                    {{--                                                                        <path d="M1 13L7 7L1 1" stroke="currentcolor"--}}
                                                    {{--                                                                              stroke-width="2" stroke-linecap="round"--}}
                                                    {{--                                                                              stroke-linejoin="round" />--}}
                                                    {{--                                                                    </svg>--}}
                                                    {{--                                                                </button>--}}
                                                    {{--                                                            </div>--}}
                                                    {{--                                                        @endif--}}
                                                    {{--                                                    </figure>--}}
                                                    @if ($trip->defaultPrice !== null)
                                                        <span
                                                            class="bg-[#FF754C] absolute top-5 font-semibold -left-1  text-white text-center text-sm inline-block max-w-[79px] px-2 py-1 rounded-r-lg rounded-bl-lg before:content-[''] before:-top-[7px] before:left-0 before:absolute before:-z-[1] before:block before:border-[5px] before:rounded-full before:border-[#B44828] before:box-content">

                                                            <span
                                                                x-text="calculateSavingPercentage({{ $trip->defaultPrice->crossed_price }}, {{ $trip->defaultPrice->selling_price }})">
                                                            </span>% OFF
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="md:max-w-[340px] flex-1">
                                                    <h3 class="text-3xl"><a
                                                            href="{{ ' /' . $seoTripSlug . '/' . $trip->slug }}"
                                                            class="hover:text-primary-100">{{ $trip->name }}</a>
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
                                                                    @if ($trip->defaultPrice !== null)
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
                                                    <a href="{{ ' /' . $seoTripSlug . '/' . $trip->slug }}"
                                                       class="mt-4 block w-full text-center py-2.5 group rounded-lg border-2
                                                text-white border-primary-100 font-medium transition-all
                                                bg-gradient-custom">
                                                        View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        @if (!$loop->last)
                                            <div class="border-dashed border-b border-base-30 mt-6"></div>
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

    <!-- TW Elements is free under AGPL, with commercial license required for specific uses. See more details: https://tw-elements.com/license/ and contact us for queries at tailwind@mdbootstrap.com -->
    {{--    @foreach ($trips as $trip)--}}
    {{--        <span>{{$trip->name}}</span><br />--}}
    {{--        <div--}}
    {{--            id="carouselExampleCaptions{{$trip->id}}"--}}
    {{--            class="relative"--}}
    {{--            data-te-carousel-init--}}
    {{--            data-te-ride="carousel">--}}
    {{--            <!--Carousel indicators-->--}}
    {{--            <div--}}
    {{--                class="absolute bottom-0 left-0 right-0 z-[2] mx-[15%] mb-4 flex list-none justify-center p-0"--}}
    {{--                data-te-carousel-indicators>--}}
    {{--                <button--}}
    {{--                    type="button"--}}
    {{--                    data-te-target="#carouselExampleCaptions{{$trip->id}}"--}}
    {{--                    data-te-slide-to="0"--}}
    {{--                    data-te-carousel-active--}}
    {{--                    class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-white bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none"--}}
    {{--                    aria-current="true"--}}
    {{--                    aria-label="Slide 1"></button>--}}
    {{--                <button--}}
    {{--                    type="button"--}}
    {{--                    data-te-target="#carouselExampleCaptions{{$trip->id}}"--}}
    {{--                    data-te-slide-to="1"--}}
    {{--                    class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-white bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none"--}}
    {{--                    aria-label="Slide 2"></button>--}}
    {{--                <button--}}
    {{--                    type="button"--}}
    {{--                    data-te-target="#carouselExampleCaptions{{$trip->id}}"--}}
    {{--                    data-te-slide-to="2"--}}
    {{--                    class="mx-[3px] box-content h-[3px] w-[30px] flex-initial cursor-pointer border-0 border-y-[10px] border-solid border-transparent bg-white bg-clip-padding p-0 -indent-[999px] opacity-50 transition-opacity duration-[600ms] ease-[cubic-bezier(0.25,0.1,0.25,1.0)] motion-reduce:transition-none"--}}
    {{--                    aria-label="Slide 3"></button>--}}
    {{--            </div>--}}

    {{--            <!--Carousel items-->--}}
    {{--            <div--}}
    {{--                class="relative w-full overflow-hidden after:clear-both after:block after:content-['']">--}}
    {{--                <!--First item-->--}}
    {{--                <div--}}
    {{--                    class="relative float-left -mr-[100%] w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"--}}
    {{--                    data-te-carousel-active--}}
    {{--                    data-te-carousel-item--}}
    {{--                    style="backface-visibility: hidden">--}}
    {{--                    <img--}}
    {{--                        src="https://tecdn.b-cdn.net/img/Photos/Slides/img%20(15).jpg"--}}
    {{--                        class="block w-full"--}}
    {{--                        alt="..." />--}}
    {{--                    <div--}}
    {{--                        class="absolute inset-x-[15%] bottom-5 hidden py-5 text-center text-white md:block">--}}
    {{--                        <h5 class="text-xl">First slide label</h5>--}}
    {{--                        <p>--}}
    {{--                            Some representative placeholder content for the first slide.--}}
    {{--                        </p>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--                <!--Second item-->--}}
    {{--                <div--}}
    {{--                    class="relative float-left -mr-[100%] hidden w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"--}}
    {{--                    data-te-carousel-item--}}
    {{--                    style="backface-visibility: hidden">--}}
    {{--                    <img--}}
    {{--                        src="https://tecdn.b-cdn.net/img/Photos/Slides/img%20(22).jpg"--}}
    {{--                        class="block w-full"--}}
    {{--                        alt="..." />--}}
    {{--                    <div--}}
    {{--                        class="absolute inset-x-[15%] bottom-5 hidden py-5 text-center text-white md:block">--}}
    {{--                        <h5 class="text-xl">Second slide label</h5>--}}
    {{--                        <p>--}}
    {{--                            Some representative placeholder content for the second slide.--}}
    {{--                        </p>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--                <!--Third item-->--}}
    {{--                <div--}}
    {{--                    class="relative float-left -mr-[100%] hidden w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"--}}
    {{--                    data-te-carousel-item--}}
    {{--                    style="backface-visibility: hidden">--}}
    {{--                    <img--}}
    {{--                        src="https://tecdn.b-cdn.net/img/Photos/Slides/img%20(23).jpg"--}}
    {{--                        class="block w-full"--}}
    {{--                        alt="..." />--}}
    {{--                    <div--}}
    {{--                        class="absolute inset-x-[15%] bottom-5 hidden py-5 text-center text-white md:block">--}}
    {{--                        <h5 class="text-xl">Third slide label</h5>--}}
    {{--                        <p>--}}
    {{--                            Some representative placeholder content for the third slide.--}}
    {{--                        </p>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}

    {{--            <!--Carousel controls - prev item-->--}}
    {{--            <button--}}
    {{--                class="absolute bottom-0 left-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-white opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-white hover:no-underline hover:opacity-90 hover:outline-none focus:text-white focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"--}}
    {{--                type="button"--}}
    {{--                data-te-target="#carouselExampleCaptions{{$trip->id}}"--}}
    {{--                data-te-slide="prev">--}}
    {{--                <span class="inline-block h-8 w-8">--}}
    {{--                  <svg--}}
    {{--                      xmlns="http://www.w3.org/2000/svg"--}}
    {{--                      fill="none"--}}
    {{--                      viewBox="0 0 24 24"--}}
    {{--                      stroke-width="1.5"--}}
    {{--                      stroke="currentColor"--}}
    {{--                      class="h-6 w-6">--}}
    {{--                    <path--}}
    {{--                        stroke-linecap="round"--}}
    {{--                        stroke-linejoin="round"--}}
    {{--                        d="M15.75 19.5L8.25 12l7.5-7.5" />--}}
    {{--                  </svg>--}}
    {{--                </span>--}}
    {{--                <span--}}
    {{--                    class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"--}}
    {{--                >Previous</span--}}
    {{--                >--}}
    {{--            </button>--}}
    {{--            <!--Carousel controls - next item-->--}}
    {{--            <button--}}
    {{--                class="absolute bottom-0 right-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-white opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-white hover:no-underline hover:opacity-90 hover:outline-none focus:text-white focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"--}}
    {{--                type="button"--}}
    {{--                data-te-target="#carouselExampleCaptions{{$trip->id}}"--}}
    {{--                data-te-slide="next">--}}
    {{--                <span class="inline-block h-8 w-8">--}}
    {{--                  <svg--}}
    {{--                      xmlns="http://www.w3.org/2000/svg"--}}
    {{--                      fill="none"--}}
    {{--                      viewBox="0 0 24 24"--}}
    {{--                      stroke-width="1.5"--}}
    {{--                      stroke="currentColor"--}}
    {{--                      class="h-6 w-6">--}}
    {{--                    <path--}}
    {{--                        stroke-linecap="round"--}}
    {{--                        stroke-linejoin="round"--}}
    {{--                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />--}}
    {{--                  </svg>--}}
    {{--                </span>--}}
    {{--                <span--}}
    {{--                    class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"--}}
    {{--                >Next</span--}}
    {{--                >--}}
    {{--            </button>--}}
    {{--        </div>--}}
    {{--    @endforeach--}}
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
                filterToggles = document.querySelectorAll('.filter-toggle');
                filterToggles.forEach(filterToggle => {
                    const filterContentWrapper = filterToggle.nextElementSibling;
                    filterContentWrapper.dataset.clientHeight = `${filterContentWrapper.clientHeight}px`;
                    let filterContentHeight = filterContentWrapper.dataset.clientHeight;
                    filterContentWrapper.style.height = filterContentHeight;

                    filterToggle.addEventListener('click', () => {
                        const parentElement = filterToggle.parentElement;
                        const filterContentWrapper = filterToggle.nextElementSibling;
                        if (parentElement.classList.contains('active')) {
                            filterContentWrapper.dataset.clientHeight =
                                `${filterContentWrapper.clientHeight}px`;
                            filterContentWrapper.style.maxHeight = `0px`;
                            parentElement.classList.remove('active');
                            return;
                        }
                        filterContentWrapper.style.maxHeight = filterContentHeight;
                        parentElement.classList.add('active');
                        return;
                    });
                });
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
                tooltips: {
                    to: function(value) {
                        return parseInt(value);
                    }
                },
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
                tooltips: {
                    to: function(value) {
                        return parseInt(value);
                    }
                },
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
            return parseInt(((firstPrice - SecondPrice) / firstPrice) * 100);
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

        {{--document.addEventListener('contentChanged', function() {--}}
        {{--    // setTimeout(() => {--}}
        {{--    document.querySelectorAll('.slider').forEach(function(sliderContainer) {--}}
        {{--        if (!sliderContainer.classList.contains('draggable')) {--}}
        {{--            new Glider(sliderContainer, {--}}
        {{--                slidesToShow: 1,--}}
        {{--                loop: true,--}}
        {{--                slidesToScroll: 1,--}}
        {{--                draggable: true,--}}
        {{--                rewind: true,--}}
        {{--                duration: 0.5,--}}
        {{--                dots: sliderContainer.parentNode.querySelector('.pagination'),--}}
        {{--                arrows: {--}}
        {{--                    prev: sliderContainer.parentNode.querySelector('.slider-prev'),--}}
        {{--                    next: sliderContainer.parentNode.querySelector('.slider-next')--}}
        {{--                }--}}
        {{--            });--}}
        {{--        }--}}
        {{--    });--}}
        {{--    // }, 1000);--}}
        {{--});--}}


    </script>
@endpush
