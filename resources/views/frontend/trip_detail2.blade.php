@extends('layouts.master')
@section('title')
    {{ ucwords($tripTitle) }} | Trip Details
@endsection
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
        <meta name="title" content="{{ $tripTitle }}">
        <meta name="description" content="{{ strip_tags(html_entity_decode($decodedtripDescription))}}">
    @endif
    @if ($seoFacebook)
        <meta property="og:title" content="{{ $seoFacebook['title'] }}">
        <meta property="og:description"
              content="{{ $seoFacebook['description'] }}">
        <meta property="og:site_name" content="{{ env('APP_NAME') }}">
        <meta property="og:image" content="{{$seoFacebook['image'] }}">
    @else
        <meta property="og:title" content="{{ $tripTitle }}">
        <meta name="og:description" content="{{ strip_tags(html_entity_decode($decodedtripDescription))}}">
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
        <meta name="twitter:description" content="{{ strip_tags(html_entity_decode($decodedtripDescription))}}">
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
            <div class="mt-6">
                @if ($breadcrumb_settings['enabled'])
                    <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
                @endif
            </div>
            <div class="mt-2 md:mt-4 flex flex-col lg:flex-row gap-10 ">
                <div class="flex-1">
                    <h1 class="text-6xl">{{ $tripTitle }}</h1>

                    {{-- Trip Info Section --}}

                    <div class="mb-10">
                        <livewire:trip-info :tripInfos="$tripInfos" />

                        <div class="lg:hidden mt-6 ">
                            <livewire:trip-booking-widget :pricing="$pricing" :currency="$currency" :highlight="$highlight"/>
                        </div>
                    </div>

                    @php
                        $hasTripDescription = $tripDescription !== "" && $tripDescription !== '""' && $tripDescription !== null && $tripDescription !=='null';
                    @endphp

                    <div id="tripNav" class=" mb-8 sticky top-0 bg-[rgb(var(--white-color))] overflow-hidden scroll-mt-14 z-[9998]">
                        <livewire:trip-detail-nav :trip="[
                            'overview' => $hasTripDescription,
                            'itinerary' => $itineraries && count($itineraries) > 0 ? true : false,
                            'includeExclude' => $includeExcludes ? true : false,
                            'availability' => $dates && count($dates['dates']) > 0 ? true : false,
                            'faq' => $faqs && count($faqs) ? true : false,
                            'map' => $map ? true : false,
                            'reviews' => false,
                        ]" />
                    </div>

                    @if ($hasTripDescription)
                        <section id="overview" class="lg:mb-16 mb-8  scroll-mt-20">
                            <x-overview :content="$tripDescription" />
                        </section>
                    @endif

                    @if ($itineraries && count($itineraries))
                        <section id="itinerary" class="lg:mb-16 mb-8 scroll-mt-20">
                            <livewire:trip-detail-itinerary :tripItineraryTitle="$itinerary_title? :'Tour Itinerary'" :itineraries="$itineraries" :durationType="$durationType" />
                        </section>
                    @endif

                    @if ($includeExcludes)
                        <section id="includeExclude" class="lg:mb-16 mb-8 scroll-mt-20">
                            <livewire:trip-include-exclude :includeExcludes="$includeExcludes" />
                        </section>
                    @endif

                    @if ($dates && count($dates['dates']) > 0)
                        <section id="availability" class="lg:mb-16 mb-8 scroll-mt-20">
                            <livewire:departure-availability :dates="$dates" :currency="$currency" :groupDiscounts="$groupDiscounts" :cutOfTime="$cutOfDetail['cutoff_time']" :cutOfUnit="$cutOfDetail['cutoff_type']" />
                        </section>
                    @endif

                    @if ($map)
                        <section id="map" class="lg:mb-16 mb-8 scroll-mt-20">
                            <livewire:trip-map :map="$map" />
                        </section>
                    @endif
                    @if ($faqs && count($faqs))
                        <section id="faq" class="lg:mb-16 mb-8 scroll-mt-20">
                            <livewire:trip-faqs :faqs="$faqs" :faqSectionTitle="$faq_section_title" />
                        </section>
                    @endif
                    @if ($other_info)
                        <section id="other_infos" class="lg:mb-16 mb-8 scroll-mt-20">
                            <x-overview :content="$other_info" title=""/>
                        </section>
                    @endif
                </div>

                <div class="flex-[0_0_380px] hidden lg:block ">
                    <div class="sticky top-0">
                        <livewire:trip-booking-widget :pricing="$pricing" :currency="$currency" :highlight="$highlight"/>
                    </div>
                </div>
            </div>

        </div>
        <div
            class="border-[rgb(var(--base-color-30))] lg:hidden border rounded-tl-[32px] rounded-tr-[32px]  sticky bottom-0 w-full shadow-7 z-[9998] bg-[rgb(var(--white-color))]">
            <div class="flex py-4 px-5 items-center justify-between ">
                <div class="">
                    <span class="text-sm font-semibold mb-1"> From <del
                            class="text-[rgb(var(--base-color-40))]">{{ $pricing['starting_price'] }}</del></span>
                    <strong class="text-xl block">{{ $pricing['discount_price'] }}</strong>
                </div>
                <div class="">
                    <a href="#availability"
                        class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 group rounded-lg  text-[rgb(var(--white-color))]  bg-gradient-custom font-medium transition-all   z-[9999]">Choose
                        your date</a>
                </div>

            </div>
        </div>
        <div>
        </div>
    </div>
@endsection
@push('scripts')
@endpush
