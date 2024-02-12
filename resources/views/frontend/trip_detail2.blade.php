@extends('layouts.master')
@section('title')
    Trip Details
@endsection
@section('content')
    @livewire('header')

    {{-- Image gallery Section--}}

    <livewire:trip-gallery :galleries="$galleries" :slide_galleries="$slide_galleries"/>

    <div>
        <div class="container-1320 mx-auto">
            @if ($breadcrumb_settings['enabled'])
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
            @endif
            <div class="md:mt-4 flex flex-col lg:flex-row gap-10 ">
                <div class="">
                    <h1 class="text-6xl">{{$tripTitle}}</h1>

                    {{-- Trip Info Section--}}

                    <div class="mb-10">
                        <livewire:trip-info :tripInfos="$tripInfos" />

                        <div class="lg:hidden mt-6 ">
                            <livewire:trip-booking-widget :pricing="$pricing" />
                        </div>
                    </div>

                    <div id="tripNav" class=" mb-8 sticky top-0 bg-white overflow-hidden scroll-mt-14 z-[9999]">
                        <livewire:trip-detail-nav />
                    </div>

                    <section id="overview" class="lg:mb-16 mb-8  scroll-mt-20">
                        @if ($tripDescription)
                            <x-overview :content="$tripDescription" />
                        @endif
                    </section>

                    <section id="itinerary" class="lg:mb-16 mb-8 scroll-mt-20">
                        @if ($itineraries && count($itineraries))
                            <livewire:trip-detail-itinerary tripItineraryTitle="Trip Itinerary"
                                :itineraries="$itineraries" />
                        @endif
                    </section>

                    <section id="includeExclude" class="lg:mb-16 mb-8 scroll-mt-20">
                        @if ($includeExcludes)
                            <livewire:trip-include-exclude :includeExcludes="$includeExcludes" />
                        @endif
                    </section>

                    @if($dates && count($dates['dates']) > 0)
                        <section id="availability" class="lg:mb-16 mb-8 scroll-mt-20">
                            <livewire:departure-availability :dates="$dates" />
                        </section>
                    @endif

                    <section id="map" class="lg:mb-16 mb-8 scroll-mt-20">
                        @if ($map)
                            <livewire:trip-map :map="$map" />
                        @endif
                    </section>

                    <section id="faq" class="lg:mb-16 mb-8 scroll-mt-20">
                        @if ($faqs && count($faqs))
                            <livewire:trip-faqs :faqs="$faqs" />
                        @endif
                    </section>
                </div>

                <div class="flex-[0_0_380px] hidden lg:block ">
                    <div class="sticky top-0">
                        <livewire:trip-booking-widget :pricing="$pricing" />

                    </div>
                </div>
            </div>

        </div>
        <div class="border-base-30 lg:hidden border rounded-tl-[32px] rounded-tr-[32px]  sticky bottom-0 w-full shadow-7 z-[9998] bg-white">
            <div class="flex py-4 px-5 items-center justify-between ">
                <div class="">
                    <span class="text-sm font-semibold mb-1"> From <del
                                class="text-base-40">{{$pricing['starting_price']}}</del></span>
                    <strong class="text-xl block">{{$pricing['discount_price']}}</strong>
                </div>
                <div class="">
                    <x-button class="rounded-lg py-2.5 px-4 z-[9999]">Choose your date</x-button>
                </div>

            </div>
        </div>
        <div>
            <!-- <div class="container-1320 mx-auto">

                   <h2 class="text-4xl mb-8">Related Trips </h2>
                   <div class="grid grid-cols-3 gap-5">
                    <div class="">
                        <figure>

                            <img class=" w-full rounded-t-3xl rounded-br-3xl object-cover h-full" srcset="https://via.placeholder.com/800x800 428w" sizes="(max-width: 767px) 428px,
                            427px" src="https://via.placeholder.com/800x800" alt="title name" />
                        </figure>
                        <div class="">
                            <span class="text-lg  text-[#8D8D8D]">
                                <span>Rome,</span> <span>Italy</span>
                            </span>
                        </div>
                    </div>
                   </div>
                </div> -->
         
        </div>
    </div>
@endsection

@push('scripts')
    <script>
    </script>
@endpush