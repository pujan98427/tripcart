@extends('layouts.master', ['class' => 'trip-activities'])
@section("meta")
    @include("frontend.partials.meta-headers", ["section_title" => "Activities"])
@endsection

@push("styles")
    <style>
        .loader {
            width: 64px;
            --b: 8px;
            aspect-ratio: 1;
            border-radius: 50%;
            padding: 1px;
            background: conic-gradient(#0000 10%, #018bff) content-box;
            -webkit-mask: repeating-conic-gradient(
                    #0000 0deg,
                    #000 1deg 20deg,
                    #0000 21deg 36deg
                ),
                radial-gradient(
                    farthest-side,
                    #0000 calc(100% - var(--b) - 1px),
                    #000 calc(100% - var(--b))
                );
            -webkit-mask-composite: destination-in;
            mask-composite: intersect;
            animation: l5 1s infinite steps(10);
        }

        @keyframes l5 {
            to {
                transform: rotate(1turn);
            }
        }

        .loader-text {
            width: fit-content;
            font-weight: 500;
            font-family: monospace;
            font-size: 20px;
            clip-path: inset(0 3ch 0 0);
            animation: l4 1s steps(4) infinite;
        }

        .loader-text:before {
            content: 'Loading...';
        }

        @keyframes l4 {
            to {
                clip-path: inset(0 -1ch 0 0);
            }
        }

        .m-activitiy-item figure {
            animation: heightFullToZero 300ms ease-in-out forwards;
        }
        .m-activitiy-item:hover figure {
            animation: heightZeroToFull 300ms ease-in-out forwards;
        }
        @keyframes heightFullToZero {
            from {
                padding-top: 100%;
            }
            to {
                padding-top: 36%;
            }
        }

        @keyframes heightZeroToFull {
            from {
                padding-top: 36%;
            }
            to {
                padding-top: 100%;
            }
        }
    </style>
@endpush
@section("content")
    <div class="shadow-11">
        @livewire("header")
    </div>
    <div class="header-bg page-banner bg-base-10">
        <div class="container-1320 mx-auto pt-6">
            @if ($breadcrumb_settings["enabled"])
                <livewire:bread-crumb
                    :breadcrumbs="$breadcrumbs"
                    :breadcrumb_settings="$breadcrumb_settings"
                />
            @endif
        </div>
        <div
            class="w-[min(calc(100%_-_32px),_873px)] mx-auto pt-8 pb-16 md:pt-14 md:pb-24"
        >
            <h1 class="text-tc_6xl text-center page-title">
                {{ $page_title ?? "Activities" }}
            </h1>
            @if ($page_description)
                <div
                    class="text-center max-w-[864px] mx-auto mt-4 page-description"
                >
                    <x-editor-description :content="$page_description" />
                </div>
            @endif
        </div>
    </div>

    <div class="container-1320 mx-auto mt-8 md:mt-14">
        @if(!\Agent::isMobile())
            <div class="grid-cols-3 gap-5 hidden md:grid">
                @foreach ($activities as $index => $activity)
                    <div
                        class="relative aspect-[5/6] rounded-lg group overflow-hidden"
                    >
                        <figure class="w-full h-full act-thumbnail">
                            @if ($activity && $activity->galleries && $activity->galleries->first())
                                @if((\Agent::isMobile() && $index > 4) || (\Agent::isDesktop() && $index > 2))
                                    <img
                                        loading="lazy"
                                        class="rounded-lg w-full object-cover h-full"
                                        srcset="{{ asset($activity->galleries->first()->full_path) }} 428w"
                                        sizes="(max-width: 767px) 428px,427px"
                                        src="{{ asset($activity->galleries->first()->full_path) }}"
                                        alt="{{ $activity->galleries->first()->title }}"
                                        width="{{ $activity->galleries->first()->width }}"
                                        height="{{ $activity->galleries->first()->height }}"
                                    />
                                @else
                                    <img
                                        class="rounded-lg w-full object-cover h-full"
                                        srcset="{{ asset($activity->galleries->first()->full_path) }} 428w"
                                        sizes="(max-width: 767px) 428px,427px"
                                        src="{{ asset($activity->galleries->first()->full_path) }}"
                                        alt="{{ $activity->galleries->first()->title }}"
                                        width="{{ $activity->galleries->first()->width }}"
                                        height="{{ $activity->galleries->first()->height }}"
                                    />
                                @endif
                            @else
                                @if((\Agent::isMobile() && $index > 4) || (!\Agent::isMobile() && $index > 2))
                                    <img
                                        loading="lazy"
                                        src="/images/blocks/destination/destination-0.jpg"
                                        alt="destination fallback image"
                                        class="rounded-lg"
                                        width="427"
                                        height="512"
                                    />
                                @else
                                    <img
                                        src="/images/blocks/destination/destination-0.jpg"
                                        alt="destination fallback image"
                                        class="rounded-lg"
                                        width="427"
                                        height="512"
                                    />
                                @endif
                            @endif
                        </figure>
                        <div class="absolute bottom-0 text-center left-0 right-0">
                            <div
                                class="pb-8 px-4 rounded-b-lg pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                            >
                                <div
                                    class="group-hover:translate-y-0 translate-y-[64px] duration-300 transition-all ease-in-out"
                                >
                                    <h2
                                        class="text-tc_xl text-[rgb(var(--white-color))] act-title"
                                    >
                                        <a
                                            href="{{ $site_url . '/' . $activity['slug'] . '/' }}"
                                            aria-label="link"
                                            class="hover:text-[rgb(var(--primary-color-100))]"
                                        >
                                            {{ $activity["name"] }}
                                        </a>
                                    </h2>
                                    @if ($activity["trips_count"] > 0)
                                        <p
                                            class="text-[rgb(var(--white-color))] mt-2 tour-count-btn"
                                        >
                                            {{ $activity["trips_count"] }} {{ $translations["tours"] }}
                                        </p>
                                    @endif
                                </div>
                                <div
                                    class="relative mt-4 translate-y-[97px] opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                                >
                                    <x-button
                                        class="inline-block py-[7px] px-6 act-btn"
                                        link="true"
                                        href="{{ $site_url . '/' . $activity['slug'] . '/' }}"
                                    >
                                        {{ $translations["View All Tours"] }}
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        @if(\Agent::isMobile())
            <div
                class="block md:hidden [&>*:not(:first-child)]:z-[1] transition-all ease-in-out"
            >
                @foreach ($activities as $index => $activity)
                    <div
                        class="relative group overflow-hidden border-t-2 m-activitiy-item border-white rounded-lg transition-all duration-300 ease-in-out [&:not(:hover)+div]:-mt-4"
                    >
                        <figure
                            class="pt-[38%] group-hover:pt-[100%] relative rounded-lg act-thumbnail"
                        >
                            @if ($activity && $activity->galleries && $activity->galleries->first())
                                @if((\Agent::isMobile() && $index > 4) || (\Agent::isDesktop() && $index > 2))
                                    <img
                                        loading="lazy"
                                        class="absolute top-0 left-0 right-0 bottom-0 rounded-lg w-full h-full object-cover transition-all duration-300 ease-in-out"
                                        srcset="{{ asset($activity->galleries->first()->full_path) }} 428w"
                                        sizes="(max-width: 767px) 428px,
                                                427px"
                                        src="{{ asset($activity->galleries->first()->full_path) }}"
                                        alt="{{ $activity->galleries->first()->title }}"
                                        width="427"
                                        height="512"
                                    />
                                @else
                                    <img
                                        class="absolute top-0 left-0 right-0 bottom-0 rounded-lg w-full h-full object-cover transition-all duration-300 ease-in-out"
                                        srcset="{{ asset($activity->galleries->first()->full_path) }} 428w"
                                        sizes="(max-width: 767px) 428px,
                                                427px"
                                        src="{{ asset($activity->galleries->first()->full_path) }}"
                                        alt="{{ $activity->galleries->first()->title }}"
                                        width="427"
                                        height="512"
                                    />
                                @endif
                            @else
                                @if((\Agent::isMobile() && $index > 4) || (\Agent::isDesktop() && $index > 2))
                                    <img
                                        loading="lazy"
                                        src="/images/blocks/destination/destination-0.jpg"
                                        alt="destination fallback image"
                                        width="427"
                                        height="512"
                                        class="absolute top-0 left-0 right-0 bottom-0 rounded-lg w-full h-full object-cover transition-all duration-300 ease-in-out"
                                    />
                                @else
                                    <img
                                        src="/images/blocks/destination/destination-0.jpg"
                                        alt="destination fallback image"
                                        width="427"
                                        height="512"
                                        class="absolute top-0 left-0 right-0 bottom-0 rounded-lg w-full h-full object-cover transition-all duration-300 ease-in-out"
                                    />
                                @endif
                            @endif
                        </figure>
                        <div
                            class="group-hover:opacity-0 absolute top-6 z-10 left-6 duration-300 transition-all ease-in-out"
                        >
                            <span
                                class="text-tc_lg font-semibold block text-[rgb(var(--white-color))] act-title"
                            >
                                <a
                                    href="{{ $site_url . '/' . $activity['slug'] . '/' }}"
                                    aria-label="link"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $activity["name"] }}
                                </a>
                            </span>
                            @if ($activity["trips_count"] > 0)
                                <p
                                    class="text-[rgb(var(--white-color))] mt-2 tour-count-btn"
                                >
                                    {{ $activity["trips_count"] }} {{ $translations["tours"] }}
                                </p>
                            @endif
                        </div>
                        <div class="absolute bottom-0 text-center left-0 right-0">
                            <div
                                class="pb-8 rounded-lg px-4 pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                            >
                                <div
                                    class="group-hover:translate-y-0 opacity-0 group-hover:opacity-100 translate-y-full duration-300 transition-all ease-in-out"
                                >
                                    <h2
                                        class="text-tc_lg text-[rgb(var(--white-color))] act-title"
                                    >
                                        <a
                                            href="{{ $site_url . '/' . $activity['slug'] . '/' }}"
                                            aria-label="link"
                                            class="hover:text-[rgb(var(--primary-color-100))]"
                                        >
                                            {{ $activity["name"] }}
                                        </a>
                                    </h2>
                                    @if ($activity["trips_count"] > 0)
                                        <p
                                            class="text-[rgb(var(--white-color))] mt-2 tour-count-btn"
                                        >
                                            {{ $activity["trips_count"] }} {{ $translations["tours"] }}
                                        </p>
                                    @endif

                                    <x-button
                                        class="inline-block py-[7px] px-6 mt-4 dest-btn"
                                        link="true"
                                        href="{{ $site_url . '/' . $activity['slug'] . '/' }}"
                                    >
                                        {{ $translations["View All Tours"] }}
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <div class="md:mt-16 mt-6 text-center">
        {{--
            <div class="loader w-20 text-[rgb(var(--primary-color-100))] mx-auto"></div>
            <div class="loader-text mx-auto mt-5"></div>
        --}}
    </div>
@endsection
