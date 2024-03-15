<link rel="stylesheet" href="{{ secure_asset('css/om-javascript-range-slider.css') }}" />
<style>
    .om-sliderrange-range {
        --range-height: 8px;
        --range-radius: 4px;
        --inner-bg: #E5E5E5;
        --slider-handle-height: 24px;
        --slider-handle-width: 24px;
        --slider-handle-bg box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);
        --slider-handle-border: 1.5px solid var(--primary-color, #2A85FF);
        height: var(--range-height);
    }

    .om-sliderrange-range-indicator,
    .om-sliderrange-range::before {
        height: var(--range-height);
    }

    .om-sliderrange-range::before {
        background: var(--inner-bg);
    }

    .om-sliderrange-range-indicator {
        background: var(--primary-color, #2A85FF);
    }

    .om-sliderrange-button-start,
    .om-sliderrange-button-end {
        background: var(--slider-handle-bg, #fff);
        border: var(--slider-handle-border, 0);
        height: var(--slider-handle-height, 16px);
        /* right: calc(var(--slider-handle-width, 16px)/2*-1);
        top: calc((var(--slider-handle-height, 16px) - var(--slider-height, 6px))/2*-1 + -1px); */
        width: var(--slider-handle-width, 16px);
    }

    .om-sliderrange-button-start:focus-visible,
    .om-sliderrange-button-end:focus-visible {
        outline: none;
    }

    :not(.active) .toggle-button {
        transform: rotate(180deg)
    }

    .active .toggle-button {
        transform: rotate(0deg)
    }
</style>
@extends('layouts.master')
@section('title')
    {{ $destination->name }}
@endsection
@section('content')
    <div class="border-b border-[rgb(var(--base-color-30))]">
        @livewire('header')
    </div>
    <div class="">
        <div class="container-1320 mx-auto">
            @if ($breadcrumb_settings['enabled'])
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
            @endif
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
                                <button wire:click="test"
                                        class="underline-offset-4 font-normal hover:underline-offset-[6px] underline text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90">
                                    Clear
                                    all
                                </button>
                            </div>

                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Duration</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                <x-svgs.ChevronDownSvg />
                            </span>
                            </div>
                            <div
                                class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] "
                                style="max-height: max-content;">
                                <div class="mt-4">
                                    <input type="range" id="duration" class="w-full" name="duration" multiple min="0"
                                           max="100" value="20" step="10" />

                                    <div class=" flex gap-1 items-center justify-between mt-3">
                                        <x-input />
                                        <x-input />
                                    </div>

                                </div>
                            </div>


                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Price</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                <x-svgs.ChevronDownSvg />
                            </span>
                            </div>
                            <div
                                class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                style="max-height: max-content;">
                                <div class="mt-4">
                                    <input type="range" id="price" class="w-full" name="price" multiple min="0"
                                           max="100"
                                           value="20" step="10" />
                                    <div class=" flex gap-1 items-center justify-between mt-3">
                                        <x-input />
                                        <x-input />
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Destination</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                <x-svgs.ChevronDownSvg />
                            </span>
                            </div>
                            <div
                                class="overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
                                <div class="mt-4 space-y-6 ">

                                    @if (count($destinations))
                                        @foreach ($destinations['root'] as $destination_filter)
                                            <div class="flex items-center justify-between">
                                                <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input class="hidden simple-checkbox" type="checkbox"
                                                   id="{{ $destination_filter->slug }}" />
                                            <label for="{{ $destination_filter->slug }}"
                                                   class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                        </span>
                                                    <label for="{{ $destination_filter->slug }}"
                                                           class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                        {{ $destination_filter->name }}
                                                    </label>
                                                </div>
                                                <span class="text-[rgb(var(--base-color-50))]">{{ $destination_filter->trips_count }}</span>
                                            </div>
                                            @if (isset($destinations[$destination_filter->id]))
                                                @foreach ($destinations[$destination_filter->id] as $child_destination)
                                                    <div class="pl-3">
                                                        <div class="flex items-center justify-between">
                                                            <div class="inline-flex items-center">
                                            <span class="inline-flex items-center">
                                                <input class="hidden simple-checkbox" type="checkbox"
                                                       id="{{ $child_destination->slug }}" />
                                                <label for="{{ $child_destination->slug }}"
                                                       class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                            </span>
                                                                <label for="{{ $child_destination->slug }}"
                                                                       class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                    {{ $child_destination->name }}
                                                                </label>
                                                            </div>
                                                            <span
                                                                class="text-[rgb(var(--base-color-50))]">{{ $child_destination->trips_count }}</span>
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
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Activities</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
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
                                            <input class="hidden simple-checkbox" type="checkbox"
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
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                        <div class="active">
                            <div class="flex items-center justify-between filter-toggle cursor-pointer">
                                <h3 class="text-lg">Difficulty Level</h3>
                                <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                <x-svgs.ChevronDownSvg />
                            </span>
                            </div>
                            <div
                                class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
                                <div class="mt-4 space-y-6">
                                    @foreach ($difficulty_levels as $difficulty_level)
                                        <div class="flex items-center justify-between">
                                            <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input class="hidden simple-checkbox" type="checkbox"
                                                   id="{{ $difficulty_level->slug }}" />
                                            <label for="{{ $difficulty_level->slug }}"
                                                   class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                        </span>
                                                <label for="{{ $difficulty_level->slug }}"
                                                       class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                    {{ $difficulty_level->title }}
                                                </label>
                                            </div>
                                            <span class="text-[rgb(var(--base-color-50))]">{{ $difficulty_level->trips_count }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="">
                    <div class="max-[1024px]:px-4 ">

                        <div class="flex items-center justify-between">
                            <h1 class="text-5xl">{{ $destination->name }}</h1>
                            <select
                                class="sass-ui text-sm border-2 border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded-xl hidden lg:block max-w-[260px] ">
                                <option value="A-Z">A-Z</option>
                                <option value="A-Z">A-Z</option>
                                <option value="A-Z">A-Z</option>
                            </select>
                        </div>
                        <x-editor-description :content="$destination->description" />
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
                                        <div class="bg-[rgb(var(--white-color))] py-9 px-5 shadow-xl">
                                            <div class="flex items-center justify-between">
                                                <button class="text-[rgb(var(--base-color-50))] remove-mobile-filter hover:text-[rgb(var(--base-color-100))]">
                                                    <x-svgs.CrossSvg />
                                                </button>
                                                <h2 class="text-lg font-medium">Sort & Filter</h2>
                                                <button
                                                    class="underline-offset-4 font-normal hover:underline-offset-[6px] underline text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90">
                                                    Clear
                                                    all
                                                </button>
                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Duration</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                    <x-svgs.ChevronDownSvg />
                                                </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)] "
                                                    style="max-height: max-content;">
                                                    <div class="mt-4">
                                                        <input type="range" id="duration" class="w-full" name="duration"
                                                               multiple
                                                               min="0" max="100" value="20" step="10" />

                                                        <div class=" flex gap-1 items-center justify-between mt-3">
                                                            <x-input />
                                                            <x-input />
                                                        </div>

                                                    </div>
                                                </div>


                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Price</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                    <x-svgs.ChevronDownSvg />
                                                </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]"
                                                    style="max-height: max-content;">
                                                    <div class="mt-4">
                                                        <input type="range" id="price" class="w-full" name="price"
                                                               multiple min="0"
                                                               max="100" value="20" step="10" />
                                                        <div class=" flex gap-1 items-center justify-between mt-3">
                                                            <x-input />
                                                            <x-input />
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="border-b border-[rgb(var(--base-color-30))] my-6"></div>
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Destination</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                    <x-svgs.ChevronDownSvg />
                                                </span>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
                                                    <div class="mt-4 space-y-6 ">

                                                        @if (count($destinations))
                                                            @foreach ($destinations['root'] as $destination_filter)
                                                                <div class="flex items-center justify-between">
                                                                    <div class="inline-flex items-center">
                                                            <span class="inline-flex items-center">
                                                                <input class="hidden simple-checkbox" type="checkbox"
                                                                       id="{{ $destination_filter->slug }}" />
                                                                <label for="{{ $destination_filter->slug }}"
                                                                       class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                            </span>
                                                                        <label for="{{ $destination_filter->slug }}"
                                                                               class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                            {{ $destination_filter->name }}
                                                                        </label>
                                                                    </div>
                                                                    <span
                                                                        class="text-[rgb(var(--base-color-50))]">{{ $destination_filter->trips_count }}</span>
                                                                </div>
                                                                @if (isset($destinations[$destination_filter->id]))
                                                                    @foreach ($destinations[$destination_filter->id] as $child_destination)
                                                                        <div class="pl-3">
                                                                            <div
                                                                                class="flex items-center justify-between">
                                                                                <div class="inline-flex items-center">
                                                                <span class="inline-flex items-center">
                                                                    <input class="hidden simple-checkbox"
                                                                           type="checkbox"
                                                                           id="{{ $child_destination->slug }}" />
                                                                    <label for="{{ $child_destination->slug }}"
                                                                           class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                                </span>
                                                                                    <label
                                                                                        for="{{ $child_destination->slug }}"
                                                                                        class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                                        {{ $child_destination->name }}
                                                                                    </label>
                                                                                </div>
                                                                                <span class="text-[rgb(var(--base-color-50))]">{{ $child_destination->trips_count
                                                                }}</span>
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
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Activities</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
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
                                                                <input class="hidden simple-checkbox" type="checkbox"
                                                                       id="{{ $activity->slug }}" />
                                                                <label for="{{ $activity->slug }}"
                                                                       class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                            </span>
                                                                    <label for="{{ $activity->slug }}"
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
                                            <div class="active">
                                                <div
                                                    class="flex items-center justify-between filter-toggle cursor-pointer">
                                                    <h3 class="text-lg">Difficulty Level</h3>
                                                    <span class="text-[rgb(var(--base-color-50))] toggle-button">
                                                    <x-svgs.ChevronDownSvg />
                                                </span>
                                                </div>
                                                <div
                                                    class=" overflow-hidden transition-all duration-[350ms] ease-[cubic-bezier(0.5,0,0,1.25)]">
                                                    <div class="mt-4 space-y-6">
                                                        @foreach ($difficulty_levels as $difficulty_level)
                                                            <div class="flex items-center justify-between">
                                                                <div class="inline-flex items-center">
                                                            <span class="inline-flex items-center">
                                                                <input class="hidden simple-checkbox" type="checkbox"
                                                                       id="{{ $difficulty_level->slug }}" />
                                                                <label for="{{ $difficulty_level->slug }}"
                                                                       class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"></label>
                                                            </span>
                                                                    <label for="{{ $difficulty_level->slug }}"
                                                                           class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-sm cursor-pointer">
                                                                        {{ $difficulty_level->title }}
                                                                    </label>
                                                                </div>
                                                                <span
                                                                    class="text-[rgb(var(--base-color-50))]">{{ $difficulty_level->trips_count }}</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                            <select
                                class="sass-ui text-sm border border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded-xl w-full lg:block max-w-[260px]">
                                <option value="A-Z">A-Z</option>
                            </select>
                        </div>
                    </div>
                    <div class="max-[1024px]:bg-primary-10 max-[1024px]:px-5 max-[1024px]:py-4">
                        <p class="text-center lg:text-left lg: mt-6 mt-4 ">480 trips found</p>
                        <div class="mt-4 space-y-6 shadow-2  bg-[rgb(var(--white-color))] py-6 rounded-3xl ">
                            @php
                                $numberOfItems = 3;
                                $items = range(1, $numberOfItems);
                            @endphp
                            @foreach ($items as $item)
                                <div class="bg-[rgb(var(--white-color))]" v-for="items in 3">
                                    <div class="px-6 ">
                                        <div class="flex md:flex-row flex-col gap-6">
                                            <figure class="relative z-10">
                                                <img class="rounded-2xl " src="https://placehold.co/321x250" alt="">

                                                <span
                                                    class="bg-[#FF754C] absolute top-5 font-semibold -left-1  text-[rgb(var(--white-color))] text-center text-sm inline-block max-w-[79px] px-2 py-1 rounded-r-lg rounded-bl-lg before:content-[''] before:-top-[7px] before:left-0 before:absolute before:-z-[1] before:block before:border-[5px] before:rounded-full before:border-[#B44828] before:box-content">15%
                                            OFF TODAY</span>
                                            </figure>
                                            <div class="md:max-w-[340px]">
                                                <h3 class="text-3xl">Everest Base Camp Trek</h3>
                                                <div class="flex gap-2 items-center mt-2">
                                                    <strong class="text-lg font-semibold">4.9</strong>
                                                    <span class="inline-block text-[#FBB040]">
                                                <StarSvg />
                                            </span>
                                                    <span>(12 reviews)</span>
                                                </div>
                                                <p class="mt-2     ">Highly recommended Everest Base Camp Trek via Gokyo
                                                    Ri
                                                    - 12
                                                    days...</p>
                                                <div class="space-y-2 mt-4">
                                                    <div class="flex justify-between text-sm">
                                                        <strong
                                                            class="font-semibold flex-[0_0_110px] ">Destination:</strong>
                                                        <span>Makalu Region, Nepal</span>
                                                    </div>
                                                    <div class="flex justify-between text-sm">
                                                        <strong
                                                            class="font-semibold flex-[0_0_110px] ">Activities:</strong>
                                                        <span>Trekking, Historic Sites <button
                                                                class="text-[rgb(var(--primary-color-100))] font-normal">+3
                                                        more</button> </span>
                                                    </div>
                                                    <div class="flex justify-between text-sm">
                                                        <strong class="font-semibold flex-[0_0_110px] ">Grade:</strong>
                                                        <span>Challenging </span>
                                                    </div>
                                                    <div class="flex justify-between text-sm">
                                                        <strong class="font-semibold flex-[0_0_110px] ">Age
                                                            Range:</strong>
                                                        <span>16-60 years </span>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="">
                                                <div class="flex justify-between gap-8">
                                                    <div class="  ">
                                                        <p>Price/day</p>
                                                        <strong class=" ">$106 </strong>
                                                        <p class="mt-2">Days</p>
                                                        <strong class="font-semibold">14</strong>
                                                    </div>
                                                    <div class="">
                                                        <p class="  ">From
                                                            <del class="text-[#DE2D2D]">$1,175</del>
                                                        </p>
                                                        <strong class="text-2xl ">USD $1,116 </strong>
                                                        <p>You save $58</p>
                                                    </div>
                                                </div>
                                                <Button class="mt-4 w-full py-2.5">View Details</Button>
                                                <div class="">
                                                    <p class="text-sm mt-2">Next Departures</p>
                                                    <ul class="list-none mt-1 text-sm">
                                                        <li class=" flex items-center gap-1.5" v-for="items in 2">
                                                    <span class="text-[#58C27D]">
                                                        <CheckedSmallSvg />
                                                    </span> 02 Jan (10 seats available)
                                                        </li>
                                                    </ul>
                                                </div>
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
                            <Pagination v-if="paginationDummyLinks[0] < paginationDummyLinks[1]
                            " :meta="paginationDummyLinks[0]" :links="paginationDummyLinks[1]" />
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div>
    </div>

@endsection
@push('scripts')
    <script src="{{ secure_asset('js/om-javascript-range-slider.js') }}"></script>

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
                            filterContentWrapper.dataset.clientHeight = `${filterContentWrapper.clientHeight}px`;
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
        OmRangeSlider.init({
            min: 0,
            max: 100,
            unit: ' Pcs.'
        });

    </script>

@endpush
