<style>
    /* .destination-two {
  display: flex;
  flex-wrap: wrap;
}
.destination-two .grid-item {
  width: 30%;
}
.destination-two .grid-item:is(&:nth-child(1),&:nth-child(4),&:nth-child(5),&:nth-child(8))   {
  width: 67%;
} */
</style>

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
<div class="m-[var(--section-spacing)] relative destination-section destination-two">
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
                    class="mt-2 md:mt-4 textarea-content text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layout_settings[2]->value)) !!}
                </p>
            @endif
        </div>
    @endif

    <div
        class="container-1320 mx-auto destination-two grid md:grid-cols-2 lg:grid-cols-3 lg:[&>*:nth-child(1)]:col-span-2 lg:[&>*:nth-child(4)]:col-span-2 gap-5 md:gap-[22px] mt-8 md:mt-14"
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
                class="relative group overflow-hidden max-h-[450px] rounded-3xl {{ in_array($index + 1, $longImageIndex) ? "lg:col-span-2" : "" }} {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
            >
                <figure
                    class="w-full h-full thumbnail {{ $destination->defaultImage ? "" : "rounded-3xl " }}"
                >
                    @if ($destination->defaultImage)
                        <a href="{{ $url }}" aria-label="link">
                            <img
                                loading="lazy"
                                src="{{ DIRECTORY_SEPARATOR . $destination->defaultImage->image->full_path }}"
                                alt="{{ $destination->defaultImage->image->alt_text }}"
                                width="{{ $destination->defaultImage->image->width }}"
                                height="{{ $destination->defaultImage->image->height }}"
                                class="rounded-lg w-full h-full object-cover"
                            />
                        </a>
                    @else
                        <img
                            loading="lazy"
                            src="{{ "/images/blocks/destination-2/destination-" . strval($index % 4) . ".jpg" }}"
                            alt="destination fallback image"
                            width="{{ $destination->defaultImage ? "403" : "828" }}"
                            height="450"
                            class="rounded-lg w-full h-full object-cover"
                        />
                    @endif
                </figure>
                <div class="absolute bottom-0 left-0 right-0">
                    <div
                        class="px-6 pb-7 rounded-b-3xl pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                    >
                        <div class=" ">
                            <h3 class="text-white dest-title">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    aria-label="link"
                                    href="{{ $url }}"
                                >
                                    {{ $destination->name }}
                                </a>
                            </h3>

                            <p
                                class="text-white text-tc_sm inline-flex items-center gap-2.5 mt-2 dest-description"
                            >
                                <span>
                                    <svg
                                        width="16"
                                        height="20"
                                        viewBox="0 0 16 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M8 2.38871C4.77834 2.38871 2.16667 5.00039 2.16667 8.22205C2.16667 10.5052 3.36609 11.7488 4.8897 13.0268C5.04919 13.1606 5.21494 13.2961 5.3843 13.4346C6.28643 14.1722 7.29123 14.9938 8 16.0819C8.70877 14.9938 9.71356 14.1722 10.6157 13.4346C10.7851 13.2961 10.9508 13.1606 11.1103 13.0268C12.6339 11.7488 13.8333 10.5052 13.8333 8.22205C13.8333 5.00039 11.2217 2.38871 8 2.38871ZM0.5 8.22205C0.5 4.07991 3.85786 0.722046 8 0.722046C12.1421 0.722046 15.5 4.07991 15.5 8.22205C15.5 11.2874 13.7828 12.9605 12.1814 14.3037C12.0121 14.4457 11.8461 14.5831 11.684 14.7173C10.2504 15.9039 9.12758 16.8333 8.81715 18.3855C8.73925 18.775 8.39723 19.0554 8 19.0554C7.60277 19.0554 7.26075 18.775 7.18285 18.3855C6.87242 16.8333 5.74956 15.9039 4.31596 14.7173C4.15391 14.5831 3.98789 14.4457 3.81863 14.3037C2.21724 12.9605 0.5 11.2874 0.5 8.22205ZM8 6.55538C7.07953 6.55538 6.33333 7.30157 6.33333 8.22205C6.33333 9.14252 7.07953 9.88871 8 9.88871C8.92047 9.88871 9.66667 9.14252 9.66667 8.22205C9.66667 7.30157 8.92047 6.55538 8 6.55538ZM4.66667 8.22205C4.66667 6.3811 6.15905 4.88871 8 4.88871C9.84095 4.88871 11.3333 6.3811 11.3333 8.22205C11.3333 10.063 9.84095 11.5554 8 11.5554C6.15905 11.5554 4.66667 10.063 4.66667 8.22205Z"
                                            fill="white"
                                        />
                                    </svg>
                                </span>
                                {{ $destination->trips_count }}
                                {{ $destination->trips_count > 1 ? $translations['tours'] : $translations['tour'] }}
                            </p>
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
                aria-label="link"
                href="{{ $layout_settings && $layout_settings[6] && $layout_settings[6]->value?$layout_settings[6]->value:'#' }}"
                outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                class="inline-block relative w-full overflow-hidden py-3.5 px-6 section-btn"
            >
                {{ $layout_settings[5]->value }}
            </x-button>
        </div>
        @endif
</div>
