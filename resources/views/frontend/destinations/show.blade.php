@extends('layouts.master')
@section('title')
{{ $destination->name }}
@endsection
@section('content')
<div class="border-b border-base-30">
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
            <div class="flex-[0_0_313px] hidden lg:block ">
                <div class=" rounded-[32px] px-6 py-8 border border-base-20 shadow-6  sticky top-3">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl">
                            Sort & Filter
                        </h2>
                        <button
                            class="underline-offset-4 font-normal hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90">Clear
                            all</button>

                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg">Duration</h3>
                            <span class="text-base-50">
                                <x-svgs.ChevronDownSvg />
                            </span>
                        </div>
                        <div class="mt-4">

                            <input type="range" id="duration" name="duration" min="0" max="100" value="20" step="10" />
                            <div class=" flex gap-1 items-center justify-between mt-3">
                                <x-input />
                                <x-input />
                            </div>
                        </div>


                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg">Price</h3>
                            <span class="text-base-50">
                                <x-svgs.ChevronDownSvg />
                            </span>
                        </div>
                        <div class="mt-4">
                            <input type="range" id="price" name="price" min="0" max="100" value="20" step="10" />
                            <div class=" flex gap-1 items-center justify-between mt-3">
                                <x-input />
                                <x-input />
                            </div>
                        </div>


                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg">Destination</h3>
                            <span class="text-base-50">
                                <x-svgs.ChevronDownSvg />
                            </span>
                        </div>
                        <div class="mt-4 space-y-6">
                            @if (count($destinations['root']))
                                @foreach ($destinations['root'] as $destination_filter)
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center">
                                            <input class="hidden simple-checkbox" type="checkbox"
                                                id="{{ $destination_filter->slug }}" />
                                            <label for="{{ $destination_filter->slug }}"
                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                        </span>
                                        <label for="{{ $destination_filter->slug }}"
                                            class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                            {{ $destination_filter->name }}
                                        </label>
                                        <span class="text-base-50">{{ $destination_filter->trips_count }}</span>
                                    </div>
                                    @if (isset($destinations[$destination_filter->id]))
                                        @foreach ($destinations[$destination_filter->id] as $child_destination)
                                        <div class="flex items-center justify-between">

                                            <div class="flex items-center justify-between">
                                                <span class="inline-flex items-center">
                                                    <input class="hidden simple-checkbox" type="checkbox"
                                                        id="{{ $child_destination->slug }}" />
                                                    <label for="{{ $child_destination->slug }}"
                                                        class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                </span>
                                                <label for="{{ $child_destination->slug }}"
                                                    class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                                    {{ $child_destination->name }}
                                                </label>
                                                <span class="text-base-50">{{ $child_destination->trips_count }}</span>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg">Activities</h3>
                            <span class="text-base-50">
                                <ChevronDownSvg />
                            </span>
                        </div>
                        <div class="mt-4 space-y-6">
                            @foreach ($activities as $activity)
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center">
                                    <input class="hidden simple-checkbox" type="checkbox" id="{{ $activity->slug }}" />
                                    <label for="{{ $activity->slug }}"
                                        class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                </span>
                                <label for="{{ $activity->slug }}"
                                    class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                    {{ $activity->name }}
                                </label>
                                <span class="text-base-50">{{ $activity->trips_count }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg">Difficulty Level</h3>
                            <span class="text-base-50">
                                <ChevronDownSvg />
                            </span>
                        </div>
                        <div class="mt-4 space-y-6">
                            @foreach ($difficulty_levels as $difficulty_level)
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center">
                                    <input class="hidden simple-checkbox" type="checkbox"
                                        id="{{ $difficulty_level->slug }}" />
                                    <label for="{{ $difficulty_level->slug }}"
                                        class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                </span>
                                <label for="{{ $difficulty_level->slug }}"
                                    class="text-base-100 ml-3 font-medium text-sm cursor-pointer">
                                    {{ $difficulty_level->title }}
                                </label>
                                <span class="text-base-50">{{ $difficulty_level->trips_count }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="max-[1024px]:px-4 ">

                    <div class="flex items-center justify-between">
                        <h1 class="text-5xl">{{ $destination->name }}</h1>
                        <select class="w-full lg:block max-w-[260px]">
                            <option value="A-Z">A-Z</option>
                        </select>
                    </div>
                    <x-editor-description :content="$destination->description" />
                    <div class="border-b border-base-20 mt-6"></div>
                    <div class="flex gap-4 lg:hidden items-center justify-between py-4">
                        <button class="py-[7px] gap-2 inline-flex  px-6  text-sm">
                            <span>
                                <x-svgs.FilterSvg />
                            </span>Filter
                        </button>
                        <select class="w-full lg:block max-w-[260px]">
                            <option value="A-Z">A-Z</option>
                        </select>
                    </div>
                </div>
                <div class="max-[1024px]:bg-primary-10 max-[1024px]:px-5 max-[1024px]:py-4">
                    <p class="text-center lg:text-left lg: mt-6 mt-4 ">480 trips found</p>
                    <div class="mt-4 space-y-6 shadow-2  bg-white py-6 rounded-3xl ">
                        <div class="bg-white" v-for="items in 3">
                            <div class="px-6 ">
                                <div class="flex md:flex-row flex-col gap-6">
                                    <figure class="relative z-10">
                                        <img class="rounded-2xl " src="https://placehold.co/321x250" alt="">

                                        <span
                                            class="bg-[#FF754C] absolute top-5 font-semibold -left-1  text-white text-center text-sm inline-block max-w-[79px] px-2 py-1 rounded-r-lg rounded-bl-lg before:content-[''] before:-top-[7px] before:left-0 before:absolute before:-z-[1] before:block before:border-[5px] before:rounded-full before:border-[#B44828] before:box-content">15%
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
                                        <p class="mt-2     ">Highly recommended Everest Base Camp Trek via Gokyo Ri
                                            - 12
                                            days...</p>
                                        <div class="space-y-2 mt-4">
                                            <div class="flex justify-between text-sm">
                                                <strong class="font-semibold flex-[0_0_110px] ">Destination:</strong>
                                                <span>Makalu Region, Nepal</span>
                                            </div>
                                            <div class="flex justify-between text-sm">
                                                <strong class="font-semibold flex-[0_0_110px] ">Activities:</strong>
                                                <span>Trekking, Historic Sites <button
                                                        class="text-primary-100 font-normal">+3
                                                        more</button> </span>
                                            </div>
                                            <div class="flex justify-between text-sm">
                                                <strong class="font-semibold flex-[0_0_110px] ">Grade:</strong>
                                                <span>Challenging </span>
                                            </div>
                                            <div class="flex justify-between text-sm">
                                                <strong class="font-semibold flex-[0_0_110px] ">Age Range:</strong>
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
                                                <p class="  ">From <del class="text-[#DE2D2D]">$1,175</del></p>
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
                            <div class="border-dashed border-b border-base-30 mt-6"></div>
                        </div>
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
    <x-footer />
</div>

@endsection