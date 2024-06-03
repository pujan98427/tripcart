<style>
.destination-two {
  display: flex;
  flex-wrap: wrap;
}
.destination-two .grid-item {
  width: 30%;
}
.destination-two .grid-item:is(&:nth-child(1),&:nth-child(4),&:nth-child(5),&:nth-child(8))   {
  width: 67%;
}

</style>

@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif

<div class="m-[var(--section-spacing)] relative destination-section">
    <h2 class="text-center text-6xl">
        {{ $layout_settings && $layout_settings[1] && $layout_settings[1]->value?$layout_settings[1]->value:"Next Travel Destinations" }}
    </h2>
    <p
        class="mt-2 md:mt-4 text-center lg:text-xl font-medium"
    >
        {{ $layout_settings && $layout_settings[2] && $layout_settings[2]->value?$layout_settings[2]->value:"Popular Destinations" }}
    </p>
    <div
        class="container-1320 mx-auto  destination-two flex flex-wrap items-start gap-5 md:gap-[22px] mt-8 md:mt-14 md:[&>*:not(:nth-child(1),:nth-child(4),:nth-child(5),:nth-child(8))]:w-[35%] md:[&>*:is(:nth-child(1),:nth-child(4),:nth-child(5),:nth-child(8))]:w-[63%]"
    >
        @foreach ($destinations as $destination)
            <div
                class="relative group overflow-hidden  max-h-[450px] rounded-3xl {{ $destination->defaultImage ? '' : 'w-full h-full' }}">

                <figure class="{{ $destination->defaultImage ? '' : 'rounded-3xl h-full' }}">
                    @if ($destination->defaultImage)
                        <a  href="{{ '/explore/' . $seoDestinationSlug . '/' . $destination->slug }}">
                        <img
                            src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $destination->user_id . '-gallery' . DIRECTORY_SEPARATOR . $destination->defaultImage->image->image) }}"
                            alt=""
                            class="rounded-3xl aspect-[auto_4/3] object-cover"
                        />
                        </a>
                    @else
                    <div class="rounded-lg w-full  h-full  ">
                            <x-svgs.placeholder class="w-full h-full rounded-3xl" />
                    </div>
                    @endif
                </figure>
                <div class="absolute bottom-0  left-0 right-0">
                    <div
                        class=" px-6 pb-7 rounded-b-3xl pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                    >
                        <div
                            class=" "
                        >
                            <h3 class="text-lg text-white">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="{{ '/explore/' . $seoDestinationSlug . '/' . $destination->slug }}"
                                >{{ $destination->name }}</a
                                >
                            </h3>

                            <p class="text-white inline-flex items-center gap-2.5 mt-2 ">
                            <span>
                                <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M8 2.38871C4.77834 2.38871 2.16667 5.00039 2.16667 8.22205C2.16667 10.5052 3.36609 11.7488 4.8897 13.0268C5.04919 13.1606 5.21494 13.2961 5.3843 13.4346C6.28643 14.1722 7.29123 14.9938 8 16.0819C8.70877 14.9938 9.71356 14.1722 10.6157 13.4346C10.7851 13.2961 10.9508 13.1606 11.1103 13.0268C12.6339 11.7488 13.8333 10.5052 13.8333 8.22205C13.8333 5.00039 11.2217 2.38871 8 2.38871ZM0.5 8.22205C0.5 4.07991 3.85786 0.722046 8 0.722046C12.1421 0.722046 15.5 4.07991 15.5 8.22205C15.5 11.2874 13.7828 12.9605 12.1814 14.3037C12.0121 14.4457 11.8461 14.5831 11.684 14.7173C10.2504 15.9039 9.12758 16.8333 8.81715 18.3855C8.73925 18.775 8.39723 19.0554 8 19.0554C7.60277 19.0554 7.26075 18.775 7.18285 18.3855C6.87242 16.8333 5.74956 15.9039 4.31596 14.7173C4.15391 14.5831 3.98789 14.4457 3.81863 14.3037C2.21724 12.9605 0.5 11.2874 0.5 8.22205ZM8 6.55538C7.07953 6.55538 6.33333 7.30157 6.33333 8.22205C6.33333 9.14252 7.07953 9.88871 8 9.88871C8.92047 9.88871 9.66667 9.14252 9.66667 8.22205C9.66667 7.30157 8.92047 6.55538 8 6.55538ZM4.66667 8.22205C4.66667 6.3811 6.15905 4.88871 8 4.88871C9.84095 4.88871 11.3333 6.3811 11.3333 8.22205C11.3333 10.063 9.84095 11.5554 8 11.5554C6.15905 11.5554 4.66667 10.063 4.66667 8.22205Z" fill="white"/>
                                </svg>
                                </span>
                                {{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }} tours
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a
            class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6
            {{ $style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value=='filled'?'border-2 text-[rgba(var(--button-font-color),1)] bg-[rgba(var(--button-bg-color),1)] border-[rgba(var(--button-border-color),1)] hover:bg-[rgba(var(--button-hover-bg-color),1)] hover:text-[rgba(var(--button-hover-font-color),1)] hover:border-[rgba(var(--button-hover-border-color),1)]':'border-2 text-[rgba(var(--button-hover-font-color),1)] bg-[rgba(var(--button-hover-bg-color),1)] border-[rgba(var(--button-hover-border-color),1)] hover:bg-[rgba(var(--button-bg-color),1)] hover:text-[rgba(var(--button-font-color),1)] hover:border-[rgba(var(--button-border-color),1)]' }}"
            href="{{ $layout_settings && $layout_settings[6] && $layout_settings[6]->value?$layout_settings[6]->value:'#' }}"
        >
            {{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:"View All Destinations" }}
        </a
        >
    </div>
</div>
