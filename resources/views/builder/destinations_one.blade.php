@if ($style_settings && $style_settings[5] && $style_settings[5]->value)
    <style>
        {{ $style_settings[5]->value }}
    </style>
@endif
@php
    $animation = $style_settings && $style_settings[1] && $style_settings[1]->value ? $style_settings[1]->value : "none";
    $animationSpeed = $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value : "slow";
    $animationDelay = $style_settings && $style_settings[3] && $style_settings[3]->value ? floatval($style_settings[3]->value) : 0;
    $cardAnimation = $style_settings && $style_settings[4] && $style_settings[4]->value ? $style_settings[4]->value : "none";
@endphp
<div class="m-[var(--section-spacing)] relative destination-section destination-one">
    @if (($layout_settings && $layout_settings[1] && $layout_settings[1]->value) || ($layout_settings && $layout_settings[2] && $layout_settings[2]->value))
        <div class="container-1320 mx-auto">
            @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                >
                    {{ $layout_settings[1]->value }}
                </h2>
            @endif

            @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value)
                <p
                    class="mt-2 md:mt-4 text-center textarea-content lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layout_settings[2]->value)) !!}
                </p>
            @endif
        </div>
    @endif

    <div
        class="container-1320 mx-auto flex flex-wrap justify-center gap-y-8 gap-x-[22px] mt-8 md:mt-14"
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
                class="relative group sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
            >
                <figure
                    class="md:group-hover:scale-y-[0.9] origin-top scale-100 duration-300 transition-all ease-in-out flex items-center justify-center min-h-[280px] thumbnail"
                >
                    @if ($destination->defaultImage)
                        <a href="{{ $url }}" aria-label="link">
                            <img
                                loading="lazy"
                                src="{{ DIRECTORY_SEPARATOR . $destination->defaultImage->image->full_path }}"
                                alt="{{ $destination->defaultImage->image->alt_text }}"
                                width="{{ $destination->defaultImage->image->width }}"
                                height="{{ $destination->defaultImage->image->height }}"
                                class="rounded-lg aspect-[5/6] object-cover"
                            />
                        </a>
                    @else
                        <img
                            loading="lazy"
                            src="{{ "/images/blocks/destination/destination-1.jpg" }}"
                            alt="destination fallback image"
                            class="rounded-lg aspect-[5/6] h-full"
                            width="403"
                            height="483"
                        />
                    @endif
                </figure>
                <div
                    class="translate-y-0 md:group-hover:-translate-y-[50px] duration-300 transition-all ease-in-out"
                >
                    <div class="pt-4 md:pt-8 text-center">
                        <div
                            class="group-hover:translate-y-0 duration-300 transition-all ease-in-out"
                        >
                            <h3 class="text-tc_xl text-base-100 dest-title">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    aria-label="link"
                                    href="{{ $url }}"
                                >
                                    {{ $destination->name }}
                                </a>
                            </h3>

                            <p
                                class="[rgb(var(--base-color-80))] mt-2 dest-description"
                            >
                                {{ $destination->trips_count }}
                                {{ $destination->trips_count > 1 ? $translations['tours'] : $translations['tour'] }}
                            </p>
                        </div>
                        <div
                            class="md:absolute group:relative mt-4 w-full md:translate-y-[97px] md:opacity-0 md:group-hover:opacity-100 md:group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                        >
                            @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
                                <x-button
                                    link="true"
                                    outline="true"
                                    href="{{ $url }}"
                                    class="inline-block py-[7px] px-6 dest-btn"
                                >
                                    {{ $layout_settings[4]->value }}
                                </x-button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if ($layout_settings && $layout_settings[5] && $layout_settings[5]->value)
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto px-4 {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
        @if ($animation != 'none') style="--animation-delay: {{ $animationDelay }}ms;" @endif
    >
            <x-button
                link="true"
                href="{{ $layout_settings && $layout_settings[6] && $layout_settings[6]->value?$layout_settings[6]->value:'#' }}"
                outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6 section-btn"
            >
                {{ $layout_settings[5]->value }}
            </x-button>
        </div>
        @endif
</div>
