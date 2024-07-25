@extends('layouts.master')
@section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => ucwords($tripTitle)])
@endsection

@section("content")
    @livewire("header", ["navigations" => $navigations])

    {{-- Image gallery Section --}}

    <livewire:trip-gallery
        :galleries="$galleries"
        :slide_galleries="$slide_galleries"
    />

    <div x-data="{ modal: false }">
        <div class="container-1320 mx-auto">
            <div class="mt-6">
                @if ($breadcrumb_settings["enabled"])
                    <livewire:bread-crumb
                        :breadcrumbs="$breadcrumbs"
                        :breadcrumb_settings="$breadcrumb_settings"
                    />
                @endif
            </div>
            <div class="mt-2 md:mt-4 flex flex-col lg:flex-row gap-10">
                <div class="flex-1">
                    <h1 class="text-48 trip-title">{{ $tripTitle }}</h1>

                    {{-- Trip Info Section --}}

                    <div class="mb-10">
                        <livewire:trip-info :tripInfos="$tripInfos" />

                        <div class="lg:hidden mt-6">
                            <livewire:trip-booking-widget
                                :pricing="$pricing"
                                :currency="$currency"
                                :highlight="$highlight"
                                :inquiryFormInfo="$inquiryFormInfo"
                                :isChooseDateButtonEnabled="$dates && count($dates['dates']) > 0"
                                :index="1"
                            />
                        </div>
                    </div>

                    @php
                        $hasTripDescription = $tripDescription !== "" && $tripDescription !== '""' && $tripDescription !== null && $tripDescription !== "null";
                    @endphp

                    <div
                        x-data="{ topHeight: 0 }"
                        x-init="function() {
                            const updateTopHeight = () => {
                                const stickyMenu = document.querySelector('.sticky-menu');
                                topHeight = stickyMenu ? stickyMenu.offsetHeight : 0;
                            };

                            updateTopHeight(); 

                            const observer = new MutationObserver((mutations) => {
                                mutations.forEach((mutation) => {
                                    if (mutation.type === 'childList' || mutation.type === 'attributes') {
                                        updateTopHeight();
                                    }
                                });
                            });

                            const config = { attributes: true, childList: true, subtree: true };

                            observer.observe(document.body, config);

                            this.$watch('topHeight', () => {
                                if (!document.body.contains(this.$el)) {
                                    observer.disconnect();
                                }
                            });
                            }"
                        :class="{'mb-8 sticky pt-2  bg-[rgb(var(--white-color))] overflow-hidden scroll-mt-14 z-[9998] trip-nav': true}"
                        :style="`top: ${topHeight}px`"
                    >
                        <livewire:trip-detail-nav
                            :trip="[
                            'overview' => $hasTripDescription,
                            'itinerary' => $itineraries && count($itineraries) > 0 ? true : false,
                            'includeExclude' => $includeExcludes ? true : false,
                            'availability' => $dates && count($dates['dates']) > 0 ? true : false,
                            'faq' => $faqs && count($faqs) ? true : false,
                            'map' => $map ? true : false,
                            'reviews' => false,
]"
                        />
                    </div>

                    @if ($hasTripDescription)
                        <section
                            id="overview"
                            class="lg:mb-16 mb-8 scroll-mt-16"
                        >
                            <x-overview
                                :content="$tripDescription"
                                page="trip_description"
                            />
                        </section>
                    @endif

                    @if ($itineraries && count($itineraries))
                        <section
                            id="itinerary"
                            class="lg:mb-16 mb-8 scroll-mt-16 trip-itinerary"
                        >
                            <livewire:trip-detail-itinerary
                                :tripItineraryTitle="$itinerary_title? :'Tour Itinerary'"
                                :itineraries="$itineraries"
                                :durationType="$durationType"
                                :galleries="$galleries"
                            />
                        </section>
                    @endif

                    @if ($hasIncludeExcludes)
                        <section id="includeExclude" class="include-exclude lg:mb-16 mb-8 scroll-mt-16" >
                            <livewire:trip-include-exclude
                                :includeExcludes="$includeExcludes"
                            />
                        </section>
                    @endif

                    @if ($dates && count($dates["dates"]) > 0)
                        <section
                            id="availability"
                            class="lg:mb-16 mb-8 scroll-mt-16 trip-availability"
                        >
                            <livewire:departure-availability
                                :dates="$dates"
                                :currency="$currency"
                                :groupDiscounts="$groupDiscounts"
                                :cutOfTime="$cutOfDetail['cutoff_time']"
                                :cutOfUnit="$cutOfDetail['cutoff_type']"
                            />
                        </section>
                    @endif

                    @if ($map)
                        <section id="map" class="lg:mb-16 mb-8 scroll-mt-16">
                            <livewire:trip-map :map="$map" />
                        </section>
                    @endif

                    @if ($faqs && count($faqs))
                        <section id="faq" class="lg:mb-16 mb-8 scroll-mt-16">
                            <livewire:trip-faqs
                                :faqs="$faqs"
                                :faqSectionTitle="$faq_section_title"
                            />
                        </section>
                    @endif

                    @if ($other_info)
                        <section
                            id="other_infos"
                            class="lg:mb-16 mb-8 scroll-mt-16"
                        >
                            <x-overview
                                :content="$other_info"
                                title=""
                                page="other_info"
                            />
                        </section>
                    @endif
                </div>

                <div class="flex-[0_0_380px] hidden lg:block">
                    <div class="sticky top-12">
                        <livewire:trip-booking-widget
                            :pricing="$pricing"
                            :currency="$currency"
                            :highlight="$highlight"
                            :inquiryFormInfo="$inquiryFormInfo"
                            :isChooseDateButtonEnabled="$dates && count($dates['dates']) > 0"
                            :index="2"
                        />
                    </div>
                </div>
            </div>
        </div>
        <div
            class="border-[rgb(var(--base-color-30))] lg:hidden border rounded-tl-[32px] rounded-tr-[32px] sticky bottom-0 w-full shadow-7 z-[9998] bg-[rgb(var(--white-color))]"
        >
            <div class="flex py-4 px-5 items-center justify-between">
                <div class="">
                    <span class="text-sm font-semibold mb-1">
                        From
                        <del class="text-[rgb(var(--base-color-40))]">
                            {{ $pricing["starting_price"] }}
                        </del>
                    </span>
                    <strong class="text-xl block">
                        {{ $pricing["discount_price"] }}
                    </strong>
                </div>
                <div class="">
                    <a
                        href="#availability"
                        class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 group rounded-lg text-[rgb(var(--white-color))] bg-gradient-custom font-medium transition-all z-[9999]"
                    >
                        Choose your date
                    </a>
                </div>
            </div>
        </div>
    @if($inquiryFormInfo)
        <div class="fixed z-[99999] top-0 left-0 bottom-0 right-0 "  x-cloak x-init="modal"  x-show="modal">
            <div class="flex justify-center relative z-1 items-center h-full w-full p-4">
                <div class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-base-100 opacity-30 transition-all duration-300 ease-in-out h-full"
                            x-on:click="modal = !modal"></div>

                <div class=" w-full small-scroll max-w-[824px] overflow-y-auto max-h-[calc(100vh_-_30px)]" >
                    <div class="bg-white relative rounded-2xl p-8 min-h-[440px]"
                        >
                        <h3 class="text-xl" >
                        Inquery Form
                        </h3>
                        <button class="text-alert-red hover:opacity-70 absolute top-[22px] right-[22px]" 
                        x-on:click="modal = !modal"  >
                            <x-svgs.CrossSvg />
                        </button>
                        {!! $inquiryFormInfo['form'] !!}
                    </div>
                </div>
            </div>
        </div>
    @endif
 </div>
@endsection

@if ($seo->is_trip_schema_enabled)
    @php
        $type = issetVal($seoMataHeaders["type"] ?? "");
        $title = issetVal($seoMataHeaders["title"] ?? "");
        $description = issetVal($seoMataHeaders["description"] ?? "");
        $canonical_url = issetVal($seoMataHeaders["canonical_url"] ?? url()->current());
    @endphp

    @push("scripts")
        <script src="https://www.google.com/recaptcha/api.js" defer></script>

        <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "{{ $type }}",
                "name": "{{ $title }}",
                "url": "{{ $canonical_url }}",
                "description": "{{ $description }}",
                "provider": {
                    "@type": "Organization",
                    "name": "{{ $title }}"
                }
            }
            @if(count($faq_schemas))
                {
                    "@context":"https://schema.org",
                    "@type":"FAQ",
                    "mainEntity"@json($faq_schemas):
                }
            @endif
        </script>
    @endpush
@endif

@vite("resources/js/multi_editor.js")
