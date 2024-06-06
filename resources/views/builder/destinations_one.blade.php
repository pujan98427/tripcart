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
        class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3  gap-[22px] mt-8 md:mt-14"
    >
        @foreach ($destinations as $destination)
            <div
                v-for="item in 3"
                class="relative group ">
                <figure class="md:group-hover:scale-y-[0.9] rounded-lg overflow-hidden md:origin-top md:scale-100 duration-300 transition-all ease-in-out flex items-center justify-center md:min-h-[280px]">
                    @if ($destination->defaultImage)
                    <a  href="{{ '/' . $seoDestinationSlug . '/' . $destination->slug }}">
                        <img
                            src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $destination->user_id . '-gallery' . DIRECTORY_SEPARATOR . $destination->defaultImage->image->image) }}"
                            alt=""
                            class="rounded-lg aspect-video md:aspect-square object-cover "
                        />

                    </a>
                    @else
                    <div class="rounded-lg bg-[rgba(var(--primary-color-100),0.2)] w-full h-full aspect-video md:aspect-square">
                    </div>
                    @endif
                </figure>
                <div class="translate-y-0 md:group-hover:-translate-y-[50px] duration-300 transition-all ease-in-out">
                    <div
                        class="pt-4 md:pt-8  text-center "
                    >
                        <div
                            class="group-hover:translate-y-0  duration-300 transition-all ease-in-out"
                        >
                            <h3 class="text-2xl text-base-100">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="{{ '/' . $seoDestinationSlug . '/' . $destination->slug }}"
                                >{{ $destination->name }}</a
                                >
                            </h3>

                            <p class="[rgb(var(--base-color-80))] mt-2 text-lg">
                                {{ $destination->parentTripsCount + $destination->childDestinations->sum('trips_count') }} tours
                            </p>
                        </div>
                        <div
                            class="relative mt-4 md:translate-y-[97px] md:opacity-0 md:group-hover:opacity-100 md:group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                        >
                            <a
                                class="border-2 inline-block rounded-lg py-[7px] px-6 group text-[rgba(var(--button-hover-font-color),1)] bg-[rgba(var(--button-hover-bg-color),1)] border-[rgba(var(--button-hover-border-color),1)] hover:bg-[rgba(var(--button-bg-color),1)] hover:text-[rgba(var(--button-font-color),1)] hover:border-[rgba(var(--button-border-color),1)] font-medium transition-all"
                                href="{{ '/' . $seoDestinationSlug . '/' . $destination->slug }}"
                            >{{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value?$layout_settings[4]->value:"Explore All Tours" }}</a
                            >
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
