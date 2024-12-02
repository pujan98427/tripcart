@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif

<div class="m-[var(--section-spacing)] relative destination-section">
    @if (($layout_settings && $layout_settings[1] && $layout_settings[1]->value) || ($layout_settings && $layout_settings[2] && $layout_settings[2]->value))
        <div class="container-1320 mx-auto">
            @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
                >
                    {{ $layout_settings[1]->value }}
                </h2>
            @endif

            @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value)
                <p
                    class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                >
                    {{ $layout_settings[2]->value }}
                </p>
            @endif
        </div>
    @endif

    <div
        class="container-1320 mx-auto flex flex-wrap justify-center gap-5 md:gap-[22px] mt-8 md:mt-14"
    >
        @foreach ($destinations as $index => $destination)
            @php
                $parent_destination_slug = optional($destination->parentDestination)->slug;
                $destination_slug = $destination->slug;
                $url = "/$seoDestinationSlug";
                if (! empty($parent_destination_slug)) {
                    $url .= "/$parent_destination_slug";
                }
                $url .= "/$destination_slug/";
            @endphp

            <div
                class="relative group overflow-hidden rounded-lg sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)]"
            >
                <figure
                    class="rounded-lg overflow-hidden flex items-center justify-center dest-thumbnail"
                >
                    @if ($destination->defaultImage)
                    {{-- {{dd($destination->defaultImage, $destination->defaultImage->image)}} --}}
                        <a href="{{ $url }}" aria-label="link">
                            <img
                                loading="lazy"
                                @if($destination->defaultImage->image->mobile_thumbnail)
                                    src="{{$destination->defaultImage->image->mobile_thumbnail}}"
                                @else
                                    src="{{ Storage::url(DIRECTORY_SEPARATOR . storageOrigin("gallery", $destination->user_id) . DIRECTORY_SEPARATOR . $destination->defaultImage->image->image) }}"
                                @endif
                                alt="{{ $destination->defaultImage->image->alt_text }}"
                                width="{{ $destination->defaultImage->image->width }}"
                                height="{{ $destination->defaultImage->image->height }}"
                                class="rounded-lg aspect-[5/6] object-cover"
                            />
                        </a>
                    @else
                        <img
                            loading="lazy"
                            src="{{ "/images/blocks/destination/destination-0.jpg" }}"
                            alt="destination fallback image"
                            class="rounded-lg aspect-[5/6] h-full object-cover"
                        />
                    @endif
                </figure>
                <div class="absolute bottom-0 text-center left-0 right-0">
                    <div
                        class="pb-8 rounded-b-lg pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                    >
                        <div
                            class="group-hover:translate-y-0 duration-300 transition-all ease-in-out {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value ? "translate-y-[64px]" : "" }}"
                        >
                            <h3 class="text-tc_xl text-white dest-title">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    aria-label="link"
                                    href="{{ $url }}"
                                >
                                    {{ $destination->name }}
                                </a>
                            </h3>

                            <p class="text-white mt-2 dest-description">
                                {{ $destination->trips_count }}
                                tour{{ $destination->parentTripsCount + $destination->trips_count > 1 ? "s" : "" }}
                            </p>
                        </div>
                        @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
                            <div
                                class="relative mt-4 translate-y-[97px] opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                            >
                                <x-button
                                    link="true"
                                    href="{{ $url }}"
                                    class="inline-block py-[7px] px-6 dest-btn"
                                >
                                    {{ $layout_settings[4]->value }}
                                </x-button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        @if ($layout_settings && $layout_settings[5] && $layout_settings[5]->value)
            <x-button
                link="true"
                href="{{ $layout_settings && $layout_settings[6] && $layout_settings[6]->value?$layout_settings[6]->value:'#' }}"
                outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                class="inline-block relative w-full py-3.5 px-6 section-btn"
            >
                {{ $layout_settings[5]->value }}
            </x-button>
        @endif
    </div>
</div>
