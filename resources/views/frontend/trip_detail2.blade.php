@extends('layouts.master')
@section('title')
    {{ ucwords($tripTitle) }} | Trip Details
@endsection
@section('meta')
    <link rel="canonical" href="{{ url()->current() }}" />
    @if ($seoData)
        <meta name="robots" content="{{ $seoData['index']?' index ':'' }}{{ $seoData['no_index']?' noindex ':'' }}{{ $seoData['no_follow']?' nofollow ':'' }}{{ $seoData['no_image_index']?' noimageindex ':'' }}{{ $seoData['no_snippet']?' nosnippet ':'' }}{{ $seoData['no_archive']?' noarchive ':'' }}">
        <meta name="title" content="{{ $seoData['title'] }}" />
        <meta name="description"
            content="{{ $seoData['description'] }}">
        <meta property="og:locale" content="en_US">
        <meta property="og:type" content="website">
    @else
        <meta name="robots" content="follow index">
        <meta name="title" content="{{ $tripTitle }}">
        @if ($tripDescription !== "" && $tripDescription !== '""' && $tripDescription !== null && $tripDescription !=='null')
            @php
                if (gettype($tripDescription) === 'object') {
                    $decodedtripDescription = $tripDescription;
                } else {
                    $decodedtripDescription = json_decode($tripDescription);
                }
            @endphp
            @if ($decodedtripDescription->blocks && count($decodedtripDescription->blocks)> 0)
                <meta name="description" content="{{ strip_tags(html_entity_decode($decodedtripDescription->blocks[0]->data->text))}}">
            @endif
        @endif
    @endif
    @if ($seoFacebook)
        <meta property="og:title" content="{{ $seoFacebook['title'] }}">
        <meta property="og:description"
            content="{{ $seoFacebook['description'] }}">
        <meta property="og:site_name" content="{{ env('APP_NAME') }}">
        <meta property="og:image" content="{{$seoFacebook['image'] }}">
    @else
        <meta property="og:title" content="{{ $tripTitle }}">
        @if ($tripDescription !== "" && $tripDescription !== '""' && $tripDescription !== null && $tripDescription !=='null')
            @php
                if (gettype($tripDescription) === 'object') {
                    $decodedtripDescription = $tripDescription;
                } else {
                    $decodedtripDescription = json_decode($tripDescription);
                }
            @endphp
            @if ($decodedtripDescription->blocks && count($decodedtripDescription->blocks)> 0)
                <meta name="og:description" content="{{ strip_tags(html_entity_decode($decodedtripDescription->blocks[0]->data->text))}}">
            @endif
        @endif
        <meta property="og:site_name" content="{{ env('APP_NAME') }}">
        @if ($galleries->count()>0)
            <meta property="og:image" content="{{$galleries->first()['image'] }}">
        @endif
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
        <meta property="twitter:title" content="{{ $tripTitle }}">
        @if ($tripDescription !== "" && $tripDescription !== '""' && $tripDescription !== null && $tripDescription !=='null')
            @php
                if (gettype($tripDescription) === 'object') {
                    $decodedtripDescription = $tripDescription;
                } else {
                    $decodedtripDescription = json_decode($tripDescription);
                }
            @endphp
            @if ($decodedtripDescription->blocks && count($decodedtripDescription->blocks)> 0)
                <meta name="twitter:description" content="{{ strip_tags(html_entity_decode($decodedtripDescription->blocks[0]->data->text))}}">
            @endif
        @endif
        @if ($galleries->count()>0)
            <meta property="twitter:image" content="{{$galleries->first()['image'] }}">
        @endif
    @endif
@endsection
@section('content')
    @livewire('header', ['navigations' => $navigations])

    {{-- Image gallery Section --}}

    <livewire:trip-gallery :galleries="$galleries" :slide_galleries="$slide_galleries" />

    <div>
        <div class="container-1320 mx-auto">
            @if ($breadcrumb_settings['enabled'])
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
            @endif
            <div class="md:mt-4 flex flex-col lg:flex-row gap-10 ">
                <div class="">
                    <h1 class="text-6xl">{{ $tripTitle }}</h1>

                    {{-- Trip Info Section --}}

                    <div class="mb-10">
                        <livewire:trip-info :tripInfos="$tripInfos" />

                        <div class="lg:hidden mt-6 ">
                            <livewire:trip-booking-widget :pricing="$pricing" :currency="$currency" />
                        </div>
                    </div>

                    <div id="tripNav" class=" mb-8 sticky top-0 bg-white overflow-hidden scroll-mt-14 z-[9998]">
                        <livewire:trip-detail-nav :trip="[
                            'overview' => true,
                            'itinerary' => $itineraries && count($itineraries) > 0 ? true : false,
                            'includeExclude' => $includeExcludes ? true : false,
                            'availability' => $dates && count($dates['dates']) > 0 ? true : false,
                            'faq' => $faqs && count($faqs) ? true : false,
                            'map' => $map ? true : false,
                            'reviews' => false,
                        ]" />
                    </div>

                    <section id="overview" class="lg:mb-16 mb-8  scroll-mt-20">
                        @if ($tripDescription)
                            <x-overview :content="$tripDescription" />
                        @endif
                    </section>

                    <section id="itinerary" class="lg:mb-16 mb-8 scroll-mt-20">
                        @if ($itineraries && count($itineraries))
                            <livewire:trip-detail-itinerary :tripItineraryTitle="$itinerary_title? :'Trip Itinerary'" :itineraries="$itineraries" />
                        @endif
                    </section>

                    <section id="includeExclude" class="lg:mb-16 mb-8 scroll-mt-20">
                        @if ($includeExcludes)
                            <livewire:trip-include-exclude :includeExcludes="$includeExcludes" />
                        @endif
                    </section>

                    @if ($dates && count($dates['dates']) > 0)
                        <section id="availability" class="lg:mb-16 mb-8 scroll-mt-20">
                            <livewire:departure-availability :dates="$dates" :currency="$currency" />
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
                    <section id="other_infos" class="lg:mb-16 mb-8 scroll-mt-20">
                        @if ($other_info)
                            <x-overview :content="$other_info" title=""/>
                        @endif
                    </section>
                </div>

                <div class="flex-[0_0_380px] hidden lg:block ">
                    <div class="sticky top-0">
                        <livewire:trip-booking-widget :pricing="$pricing" :currency="$currency" />

                    </div>
                </div>
            </div>

        </div>
        <div
            class="border-base-30 lg:hidden border rounded-tl-[32px] rounded-tr-[32px]  sticky bottom-0 w-full shadow-7 z-[9998] bg-white">
            <div class="flex py-4 px-5 items-center justify-between ">
                <div class="">
                    <span class="text-sm font-semibold mb-1"> From <del
                            class="text-base-40">{{ $pricing['starting_price'] }}</del></span>
                    <strong class="text-xl block">{{ $pricing['discount_price'] }}</strong>
                </div>
                <div class="">
                    <a href="#availability"
                        class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 group rounded-lg  text-white  bg-gradient-custom font-medium transition-all   z-[9999]">Choose
                        your date</a>
                </div>

            </div>
        </div>
        <div>
        </div>
    </div>
@endsection

@push('scripts')
    <script></script>
@endpush
