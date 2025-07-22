@extends(
    "layouts.master",
    [
        "class" => "trip-detail-page " . "trip-id-" . $tripId,
    ]
)
@php
    $tripTitle = $trip["title"] . ($trip["type"] == "single day" ? "" : " - " . $trip["duration_value_day"] . " " . ($trip["duration_value_day"] == 1 ? $translations["Day"] : $translations["Days"]));
@endphp

@section("meta")
    @include(
        "frontend.partials.meta-headers",
        [
            "section_title" => ucwords($tripTitle),
            "dates" => isset($dates["dates"]) ? $dates["dates"] : [],
            "trip" => $trip,
        ]
    )
@endsection

@push("styles")
    <style>
        .trip-detail-page .sticky-menu {
            display: none;
        }

        .booking-container .booking-item {
            z-index: 2;
            position: relative;
        }

        .booking-container .booking-item:hover ~ .booking-item,
        .booking-container .booking-item:hover + .booking-item {
            z-index: 1;
        }

        .editor-content h1 {
            font-size: clamp(1.75em, 5vw, 2.66em);
        }

        .editor-content h2 {
            font-size: clamp(1.556em, 1vw + 1.25em, 1.778em) !important;
        }

        .editor-content h3 {
            font-size: clamp(1.333em, 1vw + 1em, 1.556em) !important;
        }

        .editor-content h4 {
            font-size: clamp(1.222em, 1vw + 0.75em, 1.333em) !important;
        }

        .editor-content h5 {
            font-size: clamp(1.12em, 1vw + 0.75em, 1.223em) !important;
        }


        .editor-content h6 {
            font-size: clamp(1em, 2vw + 0.5em, 1.111em) !important;
        }
        .editor-content .codex-editor__redactor:first-child:has(.ce-header) .ce-header {
            padding-top: 0;
        }
        .trip--map__container > iframe,
        .trip--map__container > img {
            width: 100%;
            border-radius: 1em;
        }

        .single-package-item:has(input:checked) {
            border-color: rgb(var(--primary-color-100));
        }
    </style>
@endpush

@section("content")
    @livewire("header")

    {{-- Image gallery Section --}}
    <livewire:trip-gallery
        :galleries="$galleries"
        :slide_galleries="$slide_galleries"
        :counter="$agency->getValue('trip_gallery_layout')"
    />
    @php
        $hasTripDescription =
            $tripDescription !== "" &&
            $tripDescription !== '""' &&
            $tripDescription !== null &&
            $tripDescription !== "null";
    @endphp

    <div id="sticky-marker" class="relative h-0"></div>

    <div
        id="sticky-nav"
        class="fixed left-0 right-0 -top-[1px] z-50 shadow-8 bg-[rgb(var(--white-color))] pt-2 main-sticky-nav opacity-0 invisible"
    >
        <div class="container-1320 mx-auto overflow-hidden sticky-nav-content">
            <livewire:trip-detail-nav
                :trip="[
                       'tripType' => $tripType,
                       'overview' => $hasTripDescription,
                       'itinerary' => $itineraries && count($itineraries) > 0 ? true : false,
                       'includeExclude' => $hasIncludeExcludes ? true : false,
                       'availability' => $dates && count($dates['dates']) > 0 ? true : false,
                       'faq' => $faqs && count($faqs) ? true : false,
                       'map' => $map && ($map['iframe'] || $map['map_image']) ? true : false,
                       'other_infos' => $other_info != 'null' && $other_info && json_decode($other_info)->blocks ? true : false,
                       'reviews' => $tripadvisor_reviews || $google_reviews || $trustpilot_reviews ? true : false,
                       'packages' => $packages && count($packages) && $tripType != 'single day' ? true : false,
                       ]"
                :tourTabs="$tourTabs"
                :customTourTabs="$customTourTabs"
                :main_trip_nav="true"
            />
        </div>
    </div>



    <div
        x-data="{
            modal: @json($errors->any()),
            soldOutModal: @json($errors->any()),
            toggleDate: false,
            togglePackageDetail: false,
        }"
    >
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
                    <h1 class="text-tc_5xl trip-title">{{ $tripTitle }}</h1>

                    {{-- Trip Info Section --}}
                    <div class="mb-10">
                        <livewire:trip-info
                            :tripInfos="$tripInfos"
                            :tripType="$tripType"
                            :hours="$hours"
                            :minutes="$minutes"
                            :customCategory="$customCategory"
                        />
                        <div class="lg:hidden mt-6">
                            <livewire:trip-booking-widget
                                :tripType="$tripType"
                                :preview="$preview"
                                :pricing="$pricing"
                                :currency="$currency"
                                :highlight="$highlight"
                                :inquiryFormInfo="$inquiryFormInfo"
                                :isChooseDateButtonEnabled="$dates && count($dates['dates']) > 0"
                                :index="1"
                                :tripadvisor_reviews="$tripadvisor_reviews"
                                :google_reviews="$google_reviews"
                                :trustpilot_reviews="$trustpilot_reviews"
                                :review_count="$review_count"
                                :rating_value="$rating_value"
                                :contact_numbers="$contactNumbers"
                                :priceCategories="$priceCategories"
                                :booking_button_label="$agency->getValue('booking_button_label')"
                                :selectedInquiryButton="$selectedInquiryButton"
                                :inquiryButtonLinkNewTab="$inquiryButtonLinkNewTab"
                                :buttonLink="$buttonLink"
                            />
                        </div>
                    </div>

                    <div
                        class="relative page-container {{ $isSocialSharingEnabled ? "lg:pl-10 laptop-xl:pl-0" : "" }}"
                    >
                        @foreach ($tourTabs as $tourTab)
                            @if ($tourTab["id"] == "overview")
                                @if ($hasTripDescription)
                                    <section
                                        id="overview"
                                        class="lg:mb-16 mb-8 scroll-mt-16"
                                    >
                                        <x-overview
                                            :content="$tripDescription"
                                            title=""
                                            page="trip_description"
                                        />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "itinerary")
                                @if ($itineraries && count($itineraries))
                                    <section
                                        id="itinerary"
                                        class="lg:mb-16 mb-8 scroll-mt-16 trip-itinerary"
                                    >
                                        <livewire:trip-detail-itinerary
                                            :tripItineraryTitle="$itinerary_title ?: 'Tour Itinerary'"
                                            :tripType="$tripType"
                                            :itineraries="$itineraries"
                                            :durationType="$durationType"
                                            :galleries="$galleries"
                                            :agency="$agency"
                                            :altitudeChart="$altitudeChart"
                                            :isItineraryInfoEnabled="$is_itinerary_info_enabled"
                                            :chartdesc="$altitude_chart_desc"
                                        />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "includeExclude")
                                @if ($hasIncludeExcludes)
                                    <section
                                        id="includeExclude"
                                        class="include-exclude lg:mb-16 mb-8 scroll-mt-16"
                                    >
                                        <livewire:trip-include-exclude
                                            :includeExcludes="$includeExcludes"
                                        />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "packages")
                                @if ($packages && count($packages) && $tripType != "single day")
                                    <section
                                        id="packages"
                                        class="packages lg:mb-16 mb-8 scroll-mt-16"
                                    >
                                        <x-package
                                            :packages="$packages"
                                            :currency="$currency"
                                        />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "availability")
                                @if ($dates && count($dates["dates"]) > 0 && $tripType != "single day")
                                    <section
                                        id="availability"
                                        class="lg:mb-16 mb-8 scroll-mt-16 trip-availability"
                                    >
                                        <livewire:departure-availability
                                            :pricing="$pricing"
                                            :multiPackagePricing="$multiPackagePricing"
                                            :dates="$dates"
                                            :currency="$currency"
                                            :groupDiscounts="$groupDiscounts"
                                            :cutOfTime="$cutOfDetail['cutoff_time']"
                                            :cutOfUnit="$cutOfDetail['cutoff_type']"
                                            :isPreview="isset($preview) ? $preview : false"
                                            :inquiryFormInfo="$inquiryFormInfo"
                                            :soldOutFormInfo="$soldOutFormInfo"
                                            :groupSizeTitles="$groupSizeTitles"
                                            :show_custom_booking_link="$show_custom_booking_link"
                                            :custom_booking_link="$custom_booking_link"
                                            :tripPackages="$packages"
                                        />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "map")
                                @if ($map && ($map["map_image"] || $map["iframe"]))
                                    <section
                                        id="map"
                                        class="lg:mb-16 mb-8 scroll-mt-16"
                                    >
                                        <livewire:trip-map :map="$map" />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "reviews")
                                @if ($tripadvisor_reviews || $google_reviews || $trustpilot_reviews)
                                    <section
                                        id="reviews"
                                        class="lg:mb-16 mb-8 scroll-mt-16"
                                    >
                                        <livewire:trip-review
                                            :review_label="$review_label"
                                            :tripadvisor_reviews="$tripadvisor_reviews"
                                            :google_reviews="$google_reviews"
                                            :trustpilot_reviews="$trustpilot_reviews"
                                        />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "faq")
                                @if ($faqs && count($faqs))
                                    <section
                                        id="faq"
                                        class="lg:mb-16 mb-8 scroll-mt-16"
                                    >
                                        <livewire:trip-faqs
                                            :faqs="$faqs"
                                            :faqSectionTitle="$faq_section_title"
                                        />
                                    </section>
                                @endif
                            @elseif ($tourTab["id"] == "other_infos")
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
                            @elseif ($customTourTabs && array_key_exists($tourTab["id"], $customTourTabs))
                                @if ($customTourTabs[$tourTab["id"]] != null)
                                    <section
                                        id="{{ $tourTab["id"] }}"
                                        class="lg:mb-16 mb-8 scroll-mt-16"
                                    >
                                        <x-overview
                                            :content="$customTourTabs[$tourTab['id']]"
                                            title=""
                                            page="custom_tour_tab_{{$tourTab['id']}}"
                                        />
                                    </section>
                                @endif
                            @endif
                        @endforeach

                        {{-- <livewire:social-media :trip="$trip" /> --}}
                    </div>
                </div>

                <div
                    class="flex-[0_0_380px] hidden lg:block Booking-widget-container"
                >
                    <livewire:trip-booking-widget
                        :tripType="$tripType"
                        :preview="$preview"
                        :pricing="$pricing"
                        :currency="$currency"
                        :highlight="$highlight"
                        :inquiryFormInfo="$inquiryFormInfo"
                        :isChooseDateButtonEnabled="$dates && count($dates['dates']) > 0"
                        :index="2"
                        :tripadvisor_reviews="$tripadvisor_reviews"
                        :google_reviews="$google_reviews"
                        :trustpilot_reviews="$trustpilot_reviews"
                        :review_count="$review_count"
                        :rating_value="$rating_value"
                        :contact_numbers="$contactNumbers"
                        :priceCategories="$priceCategories"
                        :show_custom_booking_link="$show_custom_booking_link"
                        :custom_booking_link="$custom_booking_link"
                        :booking_button_label="$agency->getValue('booking_button_label')"
                        :selectedInquiryButton="$selectedInquiryButton"
                        :inquiryButtonLinkNewTab="$inquiryButtonLinkNewTab"
                        :buttonLink="$buttonLink"
                        :packages="$packages && count($packages) && $tripType != 'single day' ? true : false"
                    />
                </div>
            </div>
            @if ($isSocialSharingEnabled)
                <livewire:social-media-mobile
                    :data="[
                    'type' => 'trip',
                    'slug' => $trip['slug'],
                    'title' => $trip['title'],
                    'pageType' => 'trip'
                ]"
                />
            @endif
        </div>
        @if (($dates && count($dates["dates"]) > 0) || $pricing["discount_price"] || $pricing["starting_price"])
            <div
                class="border-[rgb(var(--base-color-30))] lg:hidden border rounded-tl-[24px] rounded-tr-[24px] sticky bottom-0 w-full shadow-7 z-[9998] bg-[rgb(var(--white-color))]"
                x-data="{ pricingBox: false }"
                @scroll.window="pricingBox = true"
                x-show="pricingBox"
                x-transition:enter="transition-transform duration-300 ease-in-out"
                x-transition:enter-start="opacity-0 transform translate-y-full"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition-transform duration-700 ease"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform translate-y-full"
                x-cloak
            >
                @php
                    $defaultPriceCategory = $priceCategories->where("is_default", 1)->first();
                @endphp

                @if ($defaultPriceCategory)
                    <div
                        class="flex pt-3 pb-2 px-3 items-center {{ $defaultPriceCategory["selling_price"] ? "justify-between" : "justify-center" }}"
                    >
                        <div class="flex gap-0.5 flex-col">
                            @if ($defaultPriceCategory["crossed_price"] > $defaultPriceCategory["selling_price"])
                                <span
                                    class="text-tc_xxs font-medium text-red-500 leading-5"
                                >
                                    <del>
                                        {{ formatCurrency($defaultPriceCategory["crossed_price"]) }}
                                    </del>
                                </span>
                            @endif

                            <span
                                class="text-tc_sm font-bold text-[rgb(var(--base-color-100))] leading-5"
                            >
                                {{ formatCurrency($defaultPriceCategory["selling_price"]) }}
                            </span>
                            <span
                                class="text-tc_xxs font-medium text-[rgb(var(--base-color-70))] leading-5"
                            >
                                /
                                {{ $defaultPriceCategory["label"] == "Adult" ? $translations["Adult"] : ($defaultPriceCategory["label"] == "Child" ? $translations["Child"] : $defaultPriceCategory["label"]) }}
                            </span>
                        </div>
                        @if (! $show_custom_booking_link)
                            @if ($dates && count($dates["dates"]) > 0)
                                <div class="flex items-center gap-2">
                                    @if ($whatsapp_info)
                                        <a
                                            href="{{ $whatsapp_info->whatsapp_link }}"
                                            target="_blank"
                                            rel="nofollow noopener"
                                            class="flex items-center justify-center [&>svg]:w-8 [&>svg]:h-8"
                                        >
                                            <x-svgs.WhatsappSvg
                                                class="w-10 h-10"
                                            />
                                        </a>
                                    @endif

                                    @if ($tripType == "single day")
                                        @if ($preview == true)
                                            <x-button
                                                class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full group rounded text-[rgb(var(--white-color))] font-medium transition-all z-[9999]"
                                            >
                                                {{ $agency->getValue("booking_button_label") ?? $translations["Choose your date"] }}
                                            </x-button>
                                        @else
                                            <x-button
                                                x-on:click="toggleDate = !toggleDate"
                                                class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full group rounded text-[rgb(var(--white-color))] font-medium transition-all z-[9999]"
                                            >
                                                {{ $agency->getValue("booking_button_label") ?? $translations["Choose your date"] }}
                                            </x-button>
                                        @endif
                                    @else
                                        <x-button
                                            link="true"
                                            href="#availability"
                                            class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full group rounded text-[rgb(var(--white-color))] font-medium transition-all z-[9999]"
                                        >
                                            {{ $agency->getValue("booking_button_label") ?? $translations["Choose your date"] }}
                                        </x-button>
                                    @endif
                                </div>
                            @endif
                        @else
                            <livewire:custom-booking-link
                                :custom_booking_link="$custom_booking_link"
                                :translations="$translations"
                                :show_custom_booking_link="$show_custom_booking_link"
                                :custom_booking_link="$custom_booking_link"
                            />
                        @endif
                    </div>
                @endif

                <div class="text-center mb-3 font-medium leading-3">
                    <span
                        class="text-tc_xxs text-[rgba(var(--base-color-100),0.64)]"
                    >
                        {{ $inquiryFormInfo["button_label_mobile"] ?? "Need help with booking?" }}
                    </span>
                    <button
                        type="button"
                        id="ask-qstn-btn"
                        x-on:click="
                            loadRecaptcha()
                            modal = ! modal
                        "
                        outline="true"
                        class="inquire-btn-mobile text-tc_xxs font-medium text-[rgb(var(--primary-color-100))] underline underline-offset-4 group-hover:underline-offset-[6px] hover:underline-offset-[6px] transition-all duration-300 ease-in-out"
                    >
                        {{ $inquiryFormInfo["button_label"] ?? "Ask a Question" }}
                    </button>
                </div>
            </div>
        @endif

        @if ($inquiryFormInfo && (! old("custom_form_id") || old("custom_form_id") == $formId))
            <div
                class="fixed z-[99999] top-0 left-0 bottom-0 right-0"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                x-cloak
                x-init="modal"
                x-show="modal"
            >
                <div
                    class="flex justify-center relative z-1 items-center h-full w-full"
                >
                    <div
                        class="overlay absolute z-0 inset-0 bg-base-100 opacity-30 transition-all duration-400 ease-in-out h-full"
                        x-on:click="
                            modal = ! modal
                            removeOverflowHidden()
                        "
                    ></div>

                    <div
                        class="w-full small-scroll max-w-[824px] overflow-y-auto max-h-[calc(100vh_-_30px)]"
                    >
                        <div
                            class="bg-white relative rounded-2xl mx-4 my-6 p-4 md:p-8 min-h-[440px]"
                        >
                            <h3 class="text-tc_lg">
                                {{ $inquiryFormInfo["title"] }}
                            </h3>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li
                                                class="text-alert-red text-tc_xs flex items-start my-2"
                                            >
                                                <span
                                                    class="inline-block mr-2 align-middle"
                                                >
                                                    <x-svgs.ErrorSvg />
                                                </span>
                                                <span>{{ $error }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <button
                                class="text-alert-red hover:opacity-70 absolute top-[22px] right-[22px]"
                                x-on:click="
                                    modal = ! modal
                                    removeOverflowHidden()
                                "
                            >
                                <x-svgs.CrossSvg />
                            </button>
                            <div
                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                            ></div>
                            {!! $inquiryFormInfo["form"] !!}

                            <input
                                type="hidden"
                                name="pageable_id"
                                form="CustomForm{{ $formId }}"
                                value="{{ $pageable["id"] }}"
                            />
                            <input
                                type="hidden"
                                name="pageable_type"
                                form="CustomForm{{ $formId }}"
                                value="{{ $pageable["type"] }}"
                            />
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($soldOutFormInfo && (! old("custom_form_id") || old("custom_form_id") == $soldOutFormId))
            <div
                class="fixed z-[99999] top-0 left-0 bottom-0 right-0"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                x-cloak
                x-init="soldOutModal"
                x-show="soldOutModal"
            >
                <div
                    class="flex justify-center relative z-1 items-center h-full w-full p-4"
                >
                    <div
                        class="overlay absolute z-0 inset-0 bg-base-100 opacity-30 transition-all duration-400 ease-in-out h-full"
                        x-on:click="
                            soldOutModal = ! soldOutModal
                            removeOverflowHidden()
                        "
                    ></div>

                    <div
                        class="w-full small-scroll max-w-[824px] overflow-y-auto max-h-[calc(100vh_-_30px)]"
                    >
                        <div
                            class="bg-white relative rounded-2xl p-8 min-h-[440px]"
                        >
                            <h3 class="text-tc_lg">
                                {{ $soldOutFormInfo["title"] }}
                            </h3>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li
                                                class="text-alert-red text-tc_xs flex items-start my-2"
                                            >
                                                <span
                                                    class="inline-block mr-2 align-middle"
                                                >
                                                    <x-svgs.ErrorSvg />
                                                </span>
                                                <span>{{ $error }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <button
                                class="text-alert-red hover:opacity-70 absolute top-[22px] right-[22px]"
                                x-on:click="
                                    soldOutModal = ! soldOutModal
                                    removeOverflowHidden()
                                "
                            >
                                <x-svgs.CrossSvg />
                            </button>
                            <div
                                class="border-b border-[rgb(var(--base-color-30))] my-6"
                            ></div>
                            {!! $soldOutFormInfo["form"] !!}
                            <input
                                type="hidden"
                                name="pageable_id"
                                form="CustomForm{{ $soldOutFormId }}"
                                value="{{ $pageable["id"] }}"
                            />
                            <input
                                type="hidden"
                                name="pageable_type"
                                form="CustomForm{{ $soldOutFormId }}"
                                value="{{ $pageable["type"] }}"
                            />
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($packages && count($packages) && $tripType == "single day")
            <div
                class="fixed z-[999999] top-0 left-0 bottom-0 right-0"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                x-cloak
                x-init="togglePackageDetail"
                x-show="togglePackageDetail"
            >
                <div
                    class="flex justify-center relative z-1 items-center h-full w-full p-4"
                >
                    <div
                        class="overlay absolute z-0 inset-0 bg-base-100 opacity-30 transition-all duration-400 ease-in-out h-full"
                        x-on:click="togglePackageDetail = !togglePackageDetail"
                    ></div>

                    <div
                        class="w-full small-scroll max-w-[832px] overflow-y-auto max-h-[calc(100vh_-_30px)]"
                    >
                        <div
                            class="bg-white relative rounded-xl p-4 min-h-[440px]"
                        >
                            <h3
                                class="text-tc_lg"
                                x-text="$store.packageStore.selectedPackageForDetail?.name"
                            >
                                Budget Adventure
                            </h3>
                            <button
                                class="text-alert-red hover:opacity-70 absolute top-[22px] right-[22px]"
                                x-on:click="togglePackageDetail = !togglePackageDetail"
                            >
                                <x-svgs.CrossSvg />
                            </button>
                            <div
                                class="border-b border-[rgb(var(--base-color-30))] my-4"
                            ></div>

                            @foreach ($packages as $package)
                                <div
                                    x-show="$store.packageStore.selectedPackageForDetail?.id === {{ $package->id }}"
                                    x-cloak
                                    class="flex flex-col md:flex-row"
                                >
                                    @if ($package->galleries->count() > 0)
                                        <div
                                            class="w-full md:max-w-[320px] lg:max-w-[250px] xl:max-w-[320px]"
                                        >
                                            <div
                                                id="packageCarousel-{{ $package->id }}"
                                                class="relative w-full group z-[1] slider-wrapper"
                                                data-te-carousel-init
                                                data-te-ride="false"
                                            >
                                                <!-- Carousel items -->
                                                <div
                                                    class="relative w-full after:clear-both after:block after:content-['']"
                                                >
                                                    @foreach ($package->galleries as $gallery)
                                                        <div
                                                            class="relative rounded-2xl float-left -mr-[100%] w-full !transform-none {{ $loop->index > 0 ? "opacity-0" : "" }} transition-opacity duration-[600ms] ease-in-out motion-reduce:transition-none after:content-[''] after:absolute after:w-full after:bg-gradient-to-t after:from-black/40 to-transparent after:rounded-b-2xl after:h-[68px] after:bottom-0"
                                                            {{ $loop->index < 1 ? "data-te-carousel-active" : "" }}
                                                            data-te-carousel-fade
                                                            data-te-carousel-item
                                                        >
                                                            <figure
                                                                class="rounded-2xl pt-[100%] size-full img-wrapper"
                                                            >
                                                                @if ((\Agent::isMobile() && $loop->index > 0) || (\Agent::isDesktop() && $loop->index > 1))
                                                                    <img
                                                                        loading="lazy"
                                                                        src="{{ $gallery["image"] }}"
                                                                        class="rounded-2xl thumbnail top-0 left-0 absolute align-top object-cover h-full block w-full"
                                                                        alt="{{ $gallery["image_title"] ?? "" }}"
                                                                        width="{{ $gallery["image_width"] }}"
                                                                        height="{{ $gallery["image_height"] }}"
                                                                    />
                                                                @else
                                                                    <img
                                                                        src="{{ $gallery["image"] }}"
                                                                        class="rounded-2xl thumbnail top-0 left-0 absolute align-top object-cover h-full block w-full"
                                                                        alt="{{ $gallery["image_title"] ?? "" }}"
                                                                        width="{{ $gallery["image_width"] }}"
                                                                        height="{{ $gallery["image_height"] }}"
                                                                    />
                                                                @endif
                                                            </figure>

                                                            <!-- Lightbox button -->

                                                            <button
                                                                class="absolute bottom-2 left-2 z-[10] image-link"
                                                                data-images="{{ json_encode($package->galleries->pluck("image")->toArray()) }}"
                                                                data-image-detail="{{ json_encode($gallery) }}"
                                                            >
                                                                <svg
                                                                    width="20"
                                                                    height="20"
                                                                    viewBox="0 0 20 20"
                                                                    fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg"
                                                                >
                                                                    <path
                                                                        d="M13.3333 6.66667L17.5 2.5M17.5 2.5H13.3333M17.5 2.5V6.66667M6.66667 6.66667L2.5 2.5M2.5 2.5L2.5 6.66667M2.5 2.5L6.66667 2.5M6.66667 13.3333L2.5 17.5M2.5 17.5H6.66667M2.5 17.5L2.5 13.3333M13.3333 13.3333L17.5 17.5M17.5 17.5V13.3333M17.5 17.5H13.3333"
                                                                        stroke="white"
                                                                        stroke-width="1.66667"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                    />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    @endforeach

                                                    @if ($package->galleries->count() > 1)
                                                        <!-- Show all images button -->
                                                        <button
                                                            class="absolute bottom-2 right-2 z-[1] gallery-btn bg-white text-[rgb(var(--base-color-100))] rounded-full px-3 py-0.5 font-medium text-tc_xs leading-5"
                                                            data-images="{{ json_encode($package->galleries->pluck("image")->toArray()) }}"
                                                            aria-label="Show all photos"
                                                        >
                                                            +
                                                            {{ $package->galleries->count() }}
                                                            {{ $translations["Photos"] }}
                                                        </button>
                                                    @endif

                                                    @if ($package->galleries->count() > 1)
                                                        <!--Carousel controls - prev item-->
                                                        <button
                                                            class="absolute outline-none btn-prev opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 left-0 top-1/2 -translate-y-1/2 z-[1] flex w-[15%] text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:outline-none focus:no-underline focus:outline-none motion-reduce:transition-none"
                                                            type="button"
                                                            data-te-target="#packageCarousel-{{ $package->id }}"
                                                            data-te-slide="prev"
                                                        >
                                                            <span
                                                                class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full -rotate-90"
                                                            >
                                                                <x-svgs.ChevronDownSvg />
                                                            </span>
                                                            <span
                                                                class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"
                                                            >
                                                                {{ $translations["Previous"] }}
                                                            </span>
                                                        </button>
                                                        <!--Carousel controls - next item-->
                                                        <button
                                                            class="absolute outline-none btn-next opacity-0 translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 right-0 text-[rgb(var(--base-color-100)] hover:text-[rgb(var(--primary-color-100))] top-1/2 -translate-y-1/2 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center !bg-transparent transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:opacity-90 hover:outline-none focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
                                                            type="button"
                                                            data-te-target="#packageCarousel-{{ $package->id }}"
                                                            data-te-slide="next"
                                                        >
                                                            <span
                                                                class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full rotate-90"
                                                            >
                                                                <x-svgs.ChevronDownSvg />
                                                            </span>
                                                            <span
                                                                class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]"
                                                            >
                                                                {{ $translations["Next"] }}
                                                            </span>
                                                        </button>
                                                    @endif
                                                </div>
                                                <!-- Carousel indicators -->
                                                @if ($package->galleries->count() > 1)
                                                    <div class="mt-2">
                                                        <div
                                                            class="flex items-center space-x-2 overflow-x-auto small-scroll"
                                                        >
                                                            @foreach ($package->galleries as $gallery)
                                                                <button
                                                                    class="rounded-lg overflow-hidden cursor-pointer w-[74px] h-[74px] shrink-0"
                                                                    type="button"
                                                                    data-te-target="#packageCarousel-{{ $package->id }}"
                                                                    data-te-slide-to="{{ $loop->index }}"
                                                                    data-te-carousel-active
                                                                    aria-current="{{ $loop->index < 1 ? "true" : "false" }}"
                                                                    aria-label="Slide {{ $loop->index + 1 }}"
                                                                >
                                                                    <img
                                                                        loading="lazy"
                                                                        class="object-cover size-full aspect-square"
                                                                        src="{{ $gallery["image"] }}"
                                                                        alt="{{ $gallery["image_title"] ?? "" }}"
                                                                        width="{{ $gallery["image_width"] }}"
                                                                        height="{{ $gallery["image_height"] }}"
                                                                    />
                                                                </button>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex-1 md:px-8 py-6">
                                        <h3
                                            class="text-tc_xl font-semibold"
                                            x-text="$store.packageStore.selectedPackageForDetail?.name"
                                        >
                                            selected package title
                                        </h3>
                                        <div class="mt-2">
                                            <div
                                                id="editorJsPackage{{ $package->id }}"
                                            ></div>
                                            <textarea
                                                type="hidden"
                                                id="blocksPackage{{ $package->id }}"
                                                class="hidden"
                                                name="blocks"
                                                hidden
                                            >
                                            {{ $package->description }}</textarea
                                            >
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($related_trips && count($related_trips) > 0)
            <div class="container-1320 mx-auto mt-8 lg:mt-14">
                <section id="related_trips" class="lg:mb-16 mb-8 scroll-mt-16">
                    <x-related-trips
                        :trips="$related_trips"
                        :seoTripSlug="$seo->trip"
                        :seoDestinationSlug="$seo->destination"
                        :currency="$currency"
                        :title="$translations['Related Tours']"
                    />
                </section>
            </div>
        @endif

        @if (session("message"))
            <div
                id="toast-body"
                class="fixed right-10 bottom-32 transition-transform duration-300 ease-in-out z-[99999]"
                style="display: block"
            >
                <div
                    class="rounded py-4 px-6 font-medium text-tc_xs bg-[#F6FEF9] border border-[#12B76A]"
                >
                    <p>{{ session("message") }}</p>
                </div>
            </div>
            <script>
                setTimeout(function () {
                    var toastBody = document.getElementById('toast-body');
                    if (toastBody) {
                        toastBody.style.display = 'none';
                    }
                }, 5000);
            </script>
        @endif

        <div
            class="pointer-events-none fixed inset-y-0 single-activity-booking-widget right-0 flex max-w-full z-40 transition-all ease-in-out duration-200"
            x-cloak
            :class="toggleDate ? '' : 'translate-x-full'"
        >
            <div class="max-w-[485px] w-screen pointer-events-auto single-activity-booking-widget-container">
                <div
                    x-data="initializeData({{ json_encode($priceCategories) }})"
                    @counter-event-changed.window="validateAvailability($event.detail)"
                    @date-selected.window="(e) => {dateMaxPax = e.detail.dateMaxPax; selectedDate = e.detail.date; pCategories = e.detail.priceCategories; selectedPrice = e.detail.price; timeSlots = e.detail.timeSlots; booking = e.detail.booking; bookingTime='Time'; }"
                    @package-changed.window="(e) => {categories = e.detail.categories; counterEvent= mapCounterEvent(e.detail.categories)}"
                    class="bg-[rgb(var(--white-color))] pb-8 shadow-xl h-full small-scroll overflow-y-auto"
                >
                    <div
                        class="flex items-center mt-0 single-activity-booking-widget-header transition-all ease-in-out duration-300 px-8 py-4 justify-between bg-[rgb(var(--white-color))] sticky top-0 z-[999]"
                    >
                        <h2 class="text-tc_2xl filter-title">
                            {{ $translations["Booking"] }}
                        </h2>

                        <button
                            aria-label="button"
                            class="text-[rgb(var(--base-color-100))] hover:text-alert-red"
                            x-on:click="
                                toggleDate = ! toggleDate
                                resetData()
                            "
                        >
                            <x-svgs.CrossSvg />
                        </button>
                    </div>

                    <div
                        class="border-b border-[rgb(var(--base-color-30))] mb-4"
                    ></div>



                    @if ($packages && count($packages) && $tripType == "single day")
                        <div class="">
                            <label
                                class="text-tc_sm px-8 font-semibold text-[rgb(var(--base-color-100))]"
                            >
                                {{ $translations["Choose a Package"] }}:
                            </label>
                            <div class="px-8 space-y-2 mt-2">
                                @foreach ($packages as $package)
                                    <label
                                        for="package-{{ $package->id }}"
                                        class="flex single-package-item transition-all duration-200 items-center justify-between px-4 py-3.5 border rounded-md border-[rgb(var(--base-color-30))]"
                                    >
                                        <div class="flex-1 flex items-center">
                                            <span class="inline-flex">
                                                <input
                                                    class="hidden simple-checkbox peer"
                                                    type="radio"
                                                    value="{{ $package->id }}"
                                                    name="package"
                                                    id="package-{{ $package->id }}"
                                                    x-on:change="
                                                        categories = @js($packageWisePriceCategories[$package->slug]);
                                                        counterEvent = mapCounterEvent(categories);
                                                        $store.packageStore.setSelectedPackage(@js($package), counterEvent);
                                                    "
                                                    :checked="$store.packageStore.selectedPackage?.id === {{ $package->id }}"
                                                />
                                                <label
                                                    for="package-{{ $package->id }}"
                                                    class="rounded border inline-block bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] cursor-pointer w-5 h-5"
                                                ></label>
                                            </span>

                                            <label
                                                for="package-1"
                                                class="text-tc_xs inline-block cursor-pointer pl-2 align-middle font-semibold text-[rgb(var(--base-color-100))]"
                                            >
                                                {{ $package->name }}
                                            </label>
                                        </div>
                                        <button
                                            aria-label="button"
                                            x-on:click="
                                                togglePackageDetail = ! togglePackageDetail
                                                $store.packageStore.selectedPackageForDetail = @js($package)
                                            "
                                            class="text-tc_xs text-[rgb(var(--primary-color-100))] leading-[1.2] underline underline-offset-4 group-hover:underline-offset-[6px] hover:underline-offset-[6px] transition-all duration-300 ease-in-out"
                                        >
                                            {{ $translations["View Details"] }}
                                        </button>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] mx-8 mt-4 mb-2"
                        ></div>
                    @endif



                    <div class="px-8 space-y-2 ">
                        <template
                            x-for="(category, index) in categories"
                            :key="index"
                        >
                            <div class="flex items-center justify-between">
                                <div class="">
                                    <label
                                        class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                                    >
                                        <template
                                            x-if="category.label === 'Adult'"
                                        >
                                            <span>
                                                {{ $translations["Adult"] }}
                                            </span>
                                        </template>
                                        <template
                                            x-if="category.label === 'Child'"
                                        >
                                            <span>
                                                {{ $translations["Child"] }}
                                            </span>
                                        </template>
                                        <template
                                            x-if="category.label !== 'Adult' && category.label !== 'Child'"
                                        >
                                            <span
                                                x-text="category.label"
                                            ></span>
                                        </template>
                                        <template x-if="category.age_group">
                                            <span>
                                                (
                                                <span
                                                    x-text="category.age_group"
                                                ></span>
                                                )
                                            </span>
                                        </template>
                                        <template
                                            x-if="category.description"
                                        >
                                            <span
                                                class="cursor-pointer inline-block text-[rgb(var(--base-color-50))] group relative align-text-top ml-1"
                                            >
                                                <x-svgs.TooltipSvg />
                                                <span
                                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-[-20px] w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal text-[14px] md:text-[16px] top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                >
                                                    <span
                                                        class="border-[12px] -top-6 inline-block drop-shadow-1 absolute max-md:right-[8%] border-transparent border-b-base-90"
                                                    ></span>
                                                    <span
                                                        x-text="category.description"
                                                    ></span>
                                                </span>
                                            </span>
                                        </template>
                                    </label>

                                    <template
                                        x-if="pCategories[category.label.replaceAll(' ', '')]?.discounts?.length"
                                    >
                                        <span
                                            class="cursor-pointer inline-block text-[rgb(var(--base-color-50))] group relative ml-1"
                                        >
                                            <span
                                                class="text-tc_xxs inline-block font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-[rgb(var(--primary-color-100))] hover:bg-[rgba(var(--primary-color-100),0.3)] bg-[rgba(var(--primary-color-100),0.2)]"
                                            >
                                                Group Pricing
                                            </span>
                                            <div
                                                class="absolute invisible group-hover:visible opacity-0 origin-[50%_0] group-hover:opacity-100 group-hover:auto group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] property left-0 top-full w-[291px] rounded-2xl bg-[rgb(var(--white-color))] drop-shadow-1 focus:outline-none [transition:all_0.2s_cubic-bezier(0.5,_0,_0,_1.25),opacity_0.15s_ease-out] text-tc_xs z-10"
                                            >
                                                <div class="py-5 px-6">
                                                    <div
                                                        class="flex items-center justify-between"
                                                    >
                                                        <strong
                                                            class="font-medium traveller-count"
                                                        >
                                                            {{ $translations["No. of Travelers"] }}
                                                        </strong>
                                                        <strong
                                                            class="font-medium price-per-person"
                                                        >
                                                            {{ $translations["Price/Person"] }}
                                                        </strong>
                                                    </div>
                                                    <div
                                                        class="border-b border-[rgb(var(--base-color-30))] separator my-4 mx-1"
                                                    ></div>
                                                    <div class="space-y-4">
                                                        <template
                                                            x-for="
                                                                (discount, discountIndex) in
                                                                    pCategories[category.label.replaceAll(' ', '')]?.discounts
                                                            "
                                                            :key="discountIndex"
                                                        >
                                                            <div
                                                                class="flex items-center justify-between"
                                                            >
                                                                <span
                                                                    class="inline-block"
                                                                >
                                                                    <span
                                                                        x-text="discount.min_person"
                                                                    ></span>
                                                                    -
                                                                    <span
                                                                        x-text="discount.max_person ? discount.max_person : '∞'"
                                                                    ></span>
                                                                    {{ $translations["Pax"] }}
                                                                </span>
                                                                <span
                                                                    class="text-base-90 border-b border-base-40 border-dashed flex-1 max-w-[80px] mx-1 w-full"
                                                                ></span>
                                                                <span
                                                                    x-text="$store.packageStore.getPriceWithCurrency(discount.price)"
                                                                ></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </span>
                                    </template>

                                    <template
                                        x-if="pCategories[category.label.replaceAll(' ', '')]"
                                    >
                                        <span class="text-tc_xs block">
                                            from
                                            <span
                                                x-text="
                                                    $store.packageStore.getPriceWithCurrency(
                                                        pCategories[category.label.replaceAll(' ', '')].selling_price,
                                                    )
                                                "
                                            ></span>
                                        </span>
                                    </template>
                                </div>

                                <div>
                                    <div class="flex items-center gap-3">
                                        <!-- Decrease Button -->
                                        <button
                                            class="admin border-base-60 text-tc_xxs md:text-base-60 border flex items-center justify-center rounded-full w-7 h-7 hover:text-[rgb(var(--primary-color-100))] font-semibold hover:border-[rgb(var(--primary-color-100))]"
                                            @click="changeCounter('decrease', category.label, Math.max(0, counterEvent[category.label.replaceAll(' ', '')] - 1), category.min_pax, category.max_pax)"
                                            :disabled="counterEvent[category.label.replaceAll(' ', '')] <= 0"
                                            :class="{ 'opacity-50 cursor-not-allowed': counterEvent[
                                                    category.label.replaceAll(' ', '')] ===
                                                0, 'hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]': counterEvent[
                                                    category.label.replaceAll(' ', '')] > 0 }"
                                        >
                                            ―
                                        </button>

                                        <!-- Counter Display -->
                                        <span
                                            class="text-tc_sm text-[rgb(var(--base-color-100))] transition-transform duration-300 ease-out"
                                            x-text="counterEvent[category.label.replaceAll(' ', '')]"
                                            :class="{ 'scale-105': animating }"
                                        ></span>

                                        <!-- Increase Button -->
                                        <button
                                            class="admin border-base-60 text-tc_xxs md:text-base-60 border flex items-center justify-center rounded-full w-7 h-7 hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                                            @click="changeCounter('increase', category.label, counterEvent[category.label.replaceAll(' ', '')] + 1, category.min_pax, category.max_pax)"
                                        >
                                            <span
                                                class="w-4 h-4 inline-flex items-center justify-center"
                                            >
                                                <x-svgs.AddSvg />
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div
                        class="px-8 mt-2"
                        x-show="showDateMaxPaxWarning"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform scale-95 translate-y-2"
                        x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 transform scale-95 translate-y-2"
                    >
                        <div class="bg-[#ffebeb] border border-[#df3f3f] py-2 px-4 rounded-md shadow-sm" >
                            <div class="space-y-1 text-center">
                                <label class="text-sm font-medium text-[#df3f3f] pl-9 relative">
                                    <span class="inline-block mr-4 align-text-bottom absolute left-0 -top-[3px]">
                                        <WarningSvg />
                                    </span>
                                    You can select maximum <span class="font-semibold" x-text="dateMaxPax"></span> travelers for this.
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="px-8">
                        <span
                            class="text-alert-red error-element text-[14px] font-normal items-start my-2 scroll-mt-12 hidden"
                            id="traveller-count-error"
                        >
                            <span class="inline-block mr-2 align-middle">
                                <x-svgs.ErrorSvg />
                            </span>
                            <span class="error-message-label">
                                {{ $translations["Please select at least 1 traveler."] }}
                            </span>
                        </span>
                        <div class="border-t border-base-30 mt-4 pt-4"></div>
                    </div>
                    <div class="px-8">
                        <label
                            class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                        >
                            {{ $translations["Choose a Date"] }}
                            <span class="text-alert-red">*</span>
                        </label>
                        <div class="mt-3">
                            <x-date-picker
                                :dates="isset($dates['dates']) ? $dates['dates'] : []"
                                :currency="$currency"
                                :groupDiscounts="$groupDiscounts"
                                :packageWisePriceCategories="$packageWisePriceCategories"
                                x-bind:counter-event="counterEvent"
                            />
                        </div>
                    </div>

                    <div
                        class="mt-6 px-8"
                        x-show="timeSlots && timeSlots.length"
                    >
                        <label
                            class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]"
                        >
                            {{ $translations["Choose a Time"] }}
                            <span class="text-alert-red">*</span>
                        </label>

                        <div
                            class="relative mt-3 search-item text-tc_xs flex-1 border rounded-md"
                            :class="{
                                'shadow-[0px_1px_2px_0px_rgba(42,_133,_255,_0.05),_0px_0px_0px_4px_#DCEAFC] border-primary-100': open,
                                'border-base-30': !open,
                                'cursor-not-allowed bg-base-10': !timeSlots || !timeSlots.length
                            }"
                            x-data="timeComponent()"
                            x-on:keydown.escape.prevent.stop="close(document.querySelector('.dropdown-button'))"
                            x-on:click.outside="close(document.querySelector('.dropdown-button'))"
                        >
                            <span
                                class="inline-block absolute top-[14px] left-2.5"
                                :class="!timeSlots || !timeSlots.length ? 'text-[rgb(var(--base-color-30))]' :
                                    'text-[rgb(var(--base-color-100))]'"
                            >
                                <x-svgs.ClockSvg />
                            </span>
                            <button
                                x-ref="button1"
                                x-on:click="toggle()"
                                :aria-expanded="open.toString()"
                                type="button"
                                class="dropdown-button rounded-md pl-9 pr-3 py-3.5 text-[rgb(var(--base-color-100))] flex items-center justify-between font-medium gap-2 bg-white w-full"
                                :class="{ 'cursor-not-allowed opacity-50': !timeSlots?.length }"
                                :disabled="!timeSlots?.length"
                            >
                                <span
                                    x-html="formatTimeWithMeridian(bookingTime)"
                                ></span>
                                <span
                                    class="inline-block text-base-50 rotate-180"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </button>
                            <div
                                x-ref="panel1"
                                x-show="open"
                                x-transition.origin.top.left
                                x-on:click.outside="close(document.querySelector('.dropdown-button'))"
                                style="display: none"
                                class="dropdown-panel absolute left-0 top-[calc(100%_+_5px)] w-full rounded bg-white shadow-md z-[999]"
                            >
                                <div
                                    class="cursor-pointer px-4 text-left border-[rgb(var(--base-color-30))]"
                                >
                                    <div
                                        class="filter-item"
                                        x-data="{ activePrice: true }"
                                    >
                                        <ul
                                            class="dropdown-panel absolute [&>*:not(:last-child)]:border-b left-0 list-none w-full rounded bg-white shadow-md z-[999]"
                                            x-show="open"
                                            x-transition.origin.top.left
                                            x-on:click.outside="close(document.querySelector('.dropdown-button'))"
                                            x-on:click.away="close(document.querySelector('.dropdown-button'))"
                                            style="display: none"
                                        >
                                            <template
                                                x-for="(slot, index) in timeSlots"
                                            >
                                                <li
                                                    :key="index"
                                                    x-on:click="
                                                        () => {
                                                            if (slot.status === 'Available') {
                                                                selectTime(slot.time)
                                                                bookingTime = slot.time
                                                            }
                                                        }
                                                    "
                                                    :class="{
                                                        'bg-[rgba(var(--primary-color-100),0.1)]': bookingTime === slot
                                                            .time,
                                                        'bg-[rgba(var(--base-color-100),0.1)] cursor-auto': slot.status!=='Available',
                                                        'hover:bg-[rgba(var(--primary-color-100),0.1)] cursor-pointer': slot.status=='Available'
                                                    }"
                                                    class="px-4 py-2.5 text-left border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-100))]"
                                                >
                                                    <span
                                                        x-text="formatTimeWithMeridian(slot.time)"
                                                    ></span>
                                                    <template
                                                        x-if="slot.status=='Available'"
                                                    >
                                                        <span
                                                            x-text="`- {{ $translations["available"] }}`"
                                                            class="text-alert-green capitalize"
                                                        ></span>
                                                    </template>
                                                    <template
                                                        x-if="slot.status!='Available'"
                                                    >
                                                        <span
                                                            x-text="`- {{ $translations["Sold Out"] }}`"
                                                            class="text-alert-red"
                                                        ></span>
                                                    </template>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="border-b border-[rgb(var(--base-color-30))] my-6"
                    ></div>
                    <template x-if="selectedPrice">
                        <div
                            class="flex px-8 items-center justify-between text-[rgb(var(--base-color-100))] gap-4"
                        >
                            <strong class="font-semibold">
                                {{ $translations["Price"] }}
                            </strong>
                            <strong
                                x-text="$store.packageStore.getPriceWithCurrency(selectedPrice)"
                                class="font-semibold whitespace-nowrap"
                            ></strong>
                        </div>
                    </template>
                    <div class="px-8 mt-5">
                        <a
                            aria-label="link"
                            :href="getBookingLink()"
                            @click.prevent="validateTravellers() ? window.location.href = getBookingLink() : null"
                            class="w-full px-6 py-3 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 book-btn group rounded-lg border-2 font-medium transition-all text-tc_sm text-[rgb(var(--white-color))] bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                            :class="{
                                'cursor-not-allowed opacity-50': !selectedDate || (timeSlots.length &&
                                    bookingTime === 'Time')
                            }"
                            :disabled="!selectedDate || (timeSlots.length && bookingTime === 'Time')"
                        >
                            {{ $translations["Book Now"] }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push("scripts")
    <script>
        // Sticky Navigation JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            const stickyNav = document.getElementById('sticky-nav');
            const marker = document.getElementById('sticky-marker');
            let hasScrolled = false;
            let isSticky = false;

            // Function to show sticky nav
            function showStickyNav() {
                if (!isSticky) {
                    isSticky = true;
                    stickyNav.classList.remove('opacity-0', 'invisible');
                    stickyNav.classList.add('opacity-100', 'visible');
                    document.body.classList.add('sticky-nav-enabled');
                }
            }

            // Function to hide sticky nav
            function hideStickyNav() {
                if (isSticky) {
                    isSticky = false;
                    stickyNav.classList.remove('opacity-100', 'visible');
                    stickyNav.classList.add('opacity-0', 'invisible');
                    document.body.classList.remove('sticky-nav-enabled');
                }
            }

            // Scroll event listener
            window.addEventListener('scroll', function() {
                const scrollY = window.scrollY;
                hasScrolled = scrollY > 10;

                // Get marker position
                const markerRect = marker.getBoundingClientRect();
                const isMarkerVisible = markerRect.bottom > 0;

                // Show sticky nav only if user has scrolled AND marker is not visible
                if (hasScrolled && !isMarkerVisible) {
                    showStickyNav();
                } else {
                    hideStickyNav();
                }
            });

            // Initial check
            setTimeout(function() {
                const scrollY = window.scrollY;
                hasScrolled = scrollY > 10;

                const markerRect = marker.getBoundingClientRect();
                const isMarkerVisible = markerRect.bottom > 0;

                if (hasScrolled && !isMarkerVisible) {
                    showStickyNav();
                }
            }, 100);
        });

        let recaptchaLoaded = false;

        function loadRecaptcha() {
            if (!recaptchaLoaded) {
                let script = document.createElement('script');
                script.src =
                    'https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoadCallback&render=explicit';
                script.defer = true;
                document.body.appendChild(script);
                recaptchaLoaded = true; // Ensure the script is only loaded once
            }
            const body = document.body;
            if (!body.classList.contains('overflow-hidden')) {
                body.style.overflow = 'hidden'; // Add overflow hidden style to body
            }
        }

        function removeOverflowHidden() {
            const body = document.body;
            if (body.style.overflow == 'hidden') {
                body.style.overflow = ''; // Remove overflow hidden style from body
            }
        }

        // Callback function to render reCAPTCHA instances dynamically
        function onRecaptchaLoadCallback() {
            if (typeof grecaptcha !== 'undefined') {
                // Find all elements with the .g-recaptcha class
                document.querySelectorAll('.g-recaptcha').forEach((element) => {
                    const sitekey = element.getAttribute('data-sitekey');
                    const formId = element.getAttribute('data-form-id');

                    // Render reCAPTCHA only if it hasn't been rendered on this element yet
                    if (
                        element &&
                        sitekey &&
                        !element.getAttribute('data-rendered')
                    ) {
                        grecaptcha.render(element, {
                            sitekey: sitekey,
                        });

                        // Mark the element as rendered to avoid duplicate renders
                        element.setAttribute('data-rendered', 'true');
                    }
                });
            } else {
                console.log('grecaptcha is not defined');
            }
        }

        function onSubmitCustomForm{{ $formId }}(token) {
            document.getElementById(`CustomForm{{ $formId }}`).submit();
        }

        function onSubmitCustomForm{{ $soldOutFormId }}(token) {
            document.getElementById(`CustomForm{{ $soldOutFormId }}`).submit();
        }

        function timeComponent() {
            return {
                open: false,
                toggle() {
                    this.open = !this.open;
                    if (this.open) {
                        this.$refs.button1.focus();
                    } else {
                        this.close();
                    }
                },
                close(focusAfter = null) {
                    this.open = false;
                    // if (focusAfter) focusAfter.focus();
                },
                selectTime(time) {
                    this.close();
                },
                formatTimeWithMeridian(time) {
                    if (time === 'Time') {
                        return '{{ $translations["Time"] }}';
                    }
                    let [hour, minute] = time.split(':');
                    hour = parseInt(hour, 10);
                    const meridian = hour >= 12 ? 'PM' : 'AM';
                    hour = hour % 12 || 12; // Convert to 12-hour format

                    // Pad the hour with a leading zero if it's less than 10
                    hour = String(hour).padStart(2, '0');
                    return `${hour}:${minute} ${meridian}`;
                },
            };
        }

        function initializeData(priceCategories) {
            return {
                showDateMaxPaxWarning: false,
                selectedDate: '',
                dateMaxPax:'',
                pCategories: {},
                selectedPrice: '',
                timeSlots: [],
                booking: '',
                bookingTime: 'Time',
                categories: priceCategories,
                counterEvent: mapCounterEvent(priceCategories),
                animating: false,
                init() {
                    setTimeout(() => {
                        this.$dispatch(
                            'counter-event-updated',
                            this.counterEvent,
                        );
                    }, 100);
                },
                resetData() {
                    this.selectedDate = '';
                    this.pCategories = {};
                    this.selectedPrice = '';
                    this.timeSlots = [];
                    this.booking = '';
                    this.bookingTime = 'Time';
                    Object.keys(this.counterEvent).forEach((el, index) => {
                        this.counterEvent[el] = index === 0 ? 1 : 0;
                    });
                    setTimeout(() => {
                        this.$dispatch(
                            'counter-event-updated',
                            this.counterEvent,
                        );
                    }, 300);
                },
                changeCounter(type, label, value, min_pax, max_pax) {
                    // if date has max pax set
                    if (this.dateMaxPax){
                        let totalTravellers = Object.values(
                            this.counterEvent,
                        ).reduce((sum, count) => sum + count, 0);
                        totalTravellers+=1;
                        if(totalTravellers > this.dateMaxPax && type === 'increase') {
                            this.showDateMaxPaxWarning = true;
                            // Auto-close warning after 4 seconds
                            setTimeout(() => {
                                this.showDateMaxPaxWarning = false;
                            }, 4000);
                            return;
                        }else{
                            this.showDateMaxPaxWarning = false;
                        }
                    }

                    const normalizedLabel = label.replaceAll(' ', '');
                    if (this.counterEvent[normalizedLabel] !== undefined) {
                        this.counterEvent[normalizedLabel] = value;
                        if (min_pax && value < min_pax) {
                            this.counterEvent[normalizedLabel] = min_pax;
                        }
                        if (max_pax && value > max_pax) {
                            this.counterEvent[normalizedLabel] = max_pax;
                        }
                        this.animating = true;
                        setTimeout(() => {
                            this.animating = false;
                        }, 300);

                        this.$dispatch(
                            'counter-event-updated',
                            this.counterEvent,
                        );
                    }
                },
                validateTravellers() {
                    // Check if at least one traveller is selected
                    const totalTravellers = Object.values(
                        this.counterEvent,
                    ).reduce((sum, count) => sum + count, 0);
                    const errorElement = document.getElementById(
                        'traveller-count-error',
                    );

                    if (totalTravellers <= 0) {
                        // Show error
                        errorElement.classList.remove('hidden');
                        errorElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start',
                        });
                        return false;
                    } else {
                        // Hide error if travellers are selected
                        errorElement.classList.add('hidden');
                        return true;
                    }
                },
                getBookingLink() {
                    if (
                        this.booking &&
                        (!this.timeSlots.length ||
                            (this.timeSlots.length &&
                                this.bookingTime !== 'Time'))
                    ) {
                        const counterEventQuery = encodeURIComponent(
                            JSON.stringify(this.counterEvent),
                        );
                        let url = `${this.booking}${this.bookingTime !== 'Time' ? `&time=${this.bookingTime}` : ''}&counters=${counterEventQuery}`;

                        // Access the selectedPackage from Alpine store
                        const selectedPackage =
                            Alpine.store('packageStore').selectedPackage;
                        if (selectedPackage) {
                            url += `&pkg=${selectedPackage.slug}`;
                        }

                        return url;
                    }
                    return 'javascript:void(0)';
                },
            };
        }

        function mapCounterEvent(priceCategories) {
            return priceCategories.reduce((acc, item) => {
                const key = item.label.replaceAll(' ', '');
                acc[key] = item.counter || 0;
                return acc;
            }, {});
        }
    </script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('packageStore', {
                selectedPackage: @js($packages->where('is_default')->first() ?? $packages->first()),
                selectedPackageForDetail: null,
                formatCurrency: @json(formatCurrency(10000, true)),
                counterEvent: null,
                setSelectedPackage(package, counterEvent) {
                    this.selectedPackage = package;
                    this.counterEvent = counterEvent;
                },
                getPriceWithCurrency(price) {
                    // Parse the formatting information
                    const formatInfo = this.formatCurrency;

                    // Convert price to number and apply exchange rate
                    let numericPrice = parseFloat(price) * formatInfo.exchangeRate;

                    let truncate = function(num, decimals) {
                        return (Math.floor(num * 10 ** decimals) / 10 ** decimals).toFixed(decimals);
                    };

                    // Format the number with the exact number of decimal places from settings
                    // let formattedValue = numericPrice.toFixed(Math.min(formatInfo.decimal, 2));
                    let formattedValue = truncate(numericPrice, formatInfo.decimal);

                    // round the numericPrice if decimalRound is enabled
                    if (formatInfo.decimalRound) {
                        formattedValue = Math.round(Number(formattedValue)).toString();
                    }

                    // Apply separators (first convert to string with decimal point)
                    const parts = formattedValue.split('.');

                    // Apply thousands separator to the integer part
                    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, formatInfo.thousandSeparator);

                    // Rejoin with the correct decimal separator
                    formattedValue = parts.join(formatInfo.decimalSeparator);

                    // Replace the placeholder in the format string with the formatted value
                    return formatInfo.format.replace(':amount', formattedValue);
                },
                getConvertedPrice(price) {
                    // Parse the formatting information
                    const formatInfo = this.formatCurrency;
                    let convertedPrice = parseFloat(price) * formatInfo.exchangeRate;

                    // round the numericPrice if decimalRound is enabled
                    if (formatInfo.decimalRound) {
                        convertedPrice = Math.round(convertedPrice);
                    }

                    return (convertedPrice).toFixed();
                },
            });
        });

        @if ($packages && count($packages) && $tripType == 'single day')
            window.editors = window.editors || [];
            //     push includes and excludes editor to window.editors
            @foreach ($packages as $package)
                window.editors.push({
                    editorId: "editorJsPackage{{ $package->id }}",
                    blocksId: "blocksPackage{{ $package->id }}"
                }, );
            @endforeach
        @endif
    </script>
    @vite("resources/js/livewire.js")
    @vite("resources/js/multi_editor.js")
@endpush
