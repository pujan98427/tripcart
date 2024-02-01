@extends('layouts.master')
@section('title')
Trip Details
@endsection
@section('content')
@livewire('header')

{{-- Image gallery Section--}}

<livewire:trip-gallery :galleries="$galleries" />

<div>
    <div class="container-1320 mx-auto">
        @if ($breadcrumb_settings['enabled'])
        <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
        @endif
        <div class="lg:mt-4 flex flex-col lg:flex-row gap-10 ">
            <div class="">
                <h1 class="text-6xl">{{$tripTitle}}</h1>

                {{-- Trip Info Section--}}

<<<<<<< HEAD
                <div class="">
                    <livewire:trip-info :tripInfos="$tripInfos" />

                    <div class="lg:hidden mt-6 ">
                        <livewire:trip-booking-widget :pricing="$pricing" />
                    </div>
=======
                    <div class="mb-10">
                        <div
                                class="bg-base-10 border border-base-30 pt-6 px-6 pb-24 lg:px-8 lg:py-10 rounded-3xl grid grid-cols-2 md:grid-cols-3 gap-10 mt-8">
                            @foreach($tripInfos as $tripInfo)
                                <div class="flex gap-3 flex-[1_0_30%]">
                                    <div>
                                        <i class="fas fa-{{ $tripInfo['icon'] }}"></i>
                                    </div>
                                    <div class="">
                                        <p class="text-base-50 text-sm">{{$tripInfo['name']}}</p>
                                        @if (is_array($tripInfo['value']))
                                        <p class="text-base-100 font-semibold mt-0.5">
                                                    @foreach ($tripInfo['value'] as $item)
                                                    {{$item}}
                                                    @if (!$loop->last)
                                                    ,
                                                    @endif
                                                    @endforeach
                                                </p>
                                        @else
                                            <p class="text-base-100 font-semibold mt-0.5">{{$tripInfo['value']}}</p>
                                        @endif
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        <div class="lg:hidden mt-6 ">
                            <livewire:trip-booking-widget :pricing="$pricing" />
                        </div>
                    </div>

                    <div id="tripNav" class=" mb-10 sticky top-0 bg-white scroll-mt-14 z-[9999]">
                        <livewire:trip-detail-nav />
                    </div>

                    <section id="overview" class="mb-8 scroll-mt-20">
                        <x-overview :content="$tripDescription" />
                    </section>

                    <section id="itinerary" class="mb-8 scroll-mt-20">
                        <livewire:trip-detail-itinerary tripItineraryTitle="Trip Itinerary"
                                                        :itineraries="$itineraries" />
                    </section>

                    <section id="includeExclude" class="mb-16 scroll-mt-20">
                        @if ($includeExcludes)
                            <livewire:trip-include-exclude :includeExcludes="$includeExcludes" />
                        @endif
                    </section>

                    <section id="availability" class="mb-16 scroll-mt-20">
                        <livewire:departure-availability :navigations="$navigations" />
                    </section>

                    <section id="map" class="mb-16 scroll-mt-20">
                        @if ($map)
                            <livewire:trip-map :map="$map" />
                        @endif
                    </section>

                    <section id="faq" class="mb-16 scroll-mt-20">
                        <livewire:trip-faqs :faqs="$faqs" />
                    </section>
>>>>>>> 0016e8854f559f52f604c71f616f4fd98ae4dce1
                </div>

                <div id="tripNav" class=" mt-10 sticky top-0 bg-white scroll-mt-14 z-[9999]">
                    <livewire:trip-detail-nav />
                </div>

                <section id="overview" class="mt-8 scroll-mt-20">
                    <x-overview :content="$tripDescription" />
                </section>

                <section id="itinerary" class="mt-8 scroll-mt-20">
                    <livewire:trip-detail-itinerary tripItineraryTitle="Trip Itinerary" :itineraries="$itineraries" />
                </section>

                <section id="includeExclude" class="mt-16 scroll-mt-20">
                    @if ($includeExcludes)
                    <livewire:trip-include-exclude :includeExcludes="$includeExcludes" />
                    @endif
                </section>

                <section id="availability" class="mt-16 scroll-mt-20">
                    <livewire:departure-availability :navigations="$navigations" />
                </section>

                <section id="map" class="mt-16 scroll-mt-20">
                    @if ($map)
                    <livewire:trip-map :map="$map" />
                    @endif
                </section>

                <section id="faq" class="mt-16 scroll-mt-20">
                    <livewire:trip-faqs :faqs="$faqs" />
                </section>
            </div>

            <div class="flex-[0_0_380px] hidden lg:block ">
                <livewire:trip-booking-widget :pricing="$pricing" />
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
        <x-footer />
    </div>
</div>
@endsection

@push('scripts')
<script>
</script>
@endpush