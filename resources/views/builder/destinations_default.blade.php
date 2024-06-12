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
        class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
    >
        @foreach ($destinations as $destination)
            <div
                class="relative group overflow-hidden rounded-lg">
                <figure class="rounded-lg w-full h-full flex items-center justify-center min-h-[280px]">
                    @if ($destination->defaultImage)
                    <a  href="{{ '/' . $seoDestinationSlug . '/' . $destination->slug }}">
                        <img
                            src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $destination->user_id . '-gallery' . DIRECTORY_SEPARATOR . $destination->defaultImage->image->image) }}"
                            alt=""
                            class="rounded-lg md:aspect-square m-auto object-cover"
                        />
                    </a>
                    @else
                    <div class="rounded-lg bg-[rgba(var(--primary-color-100),0.2)] h-full w-full md:aspect-square">

                    </div>
                    @endif
                </figure>
                <div class="absolute bottom-0 text-center left-0 right-0">
                    <div
                        class="pb-8 rounded-b-lg pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                    >
                        <div
                            class="group-hover:translate-y-0 translate-y-[64px] duration-300 transition-all ease-in-out"
                        >
                            <h3 class="text-2xl text-white">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="{{ '/' . $seoDestinationSlug . '/' . $destination->slug }}"
                                >{{ $destination->name }}</a
                                >
                            </h3>

                            <p class="text-white mt-2 text-lg">
                                {{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }} tours
                            </p>
                        </div>
                        <div
                            class="relative mt-4 translate-y-[97px] opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                        >
                            {{-- <a
                                class="border-2 inline-block rounded-lg py-[7px] px-6 group text-[rgba(var(--button-hover-font-color),1)] bg-[rgba(var(--button-hover-bg-color),1)] border-[rgba(var(--button-hover-border-color),1)] hover:bg-[rgba(var(--button-bg-color),1)] hover:text-[rgba(var(--button-font-color),1)] hover:border-[rgba(var(--button-border-color),1)] font-medium transition-all"
                                href="{{ '/' . $seoDestinationSlug . '/' . $destination->slug }}"
                            >
                            {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value?$layout_settings[4]->value:"Explore All Tours" }}</a
                            > --}}

                            {{-- <x-button link="true" href="#" outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"  class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6">
                                {{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:"View All Destinations" }}
                            </x-button> --}}
                            <x-button link="true" href="{{ '/' . $seoDestinationSlug . '/' . $destination->slug }}"   class="inline-block py-[7px] px-6">
                                {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value?$layout_settings[4]->value:"Explore All Tours" }}
                            </x-button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <x-button link="true" href="#" outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"  class="inline-block  relative w-full   py-3.5 px-6">
            {{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:"View All Destinations" }}
        </x-button>
    </div>
</div>
