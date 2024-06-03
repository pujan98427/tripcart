@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif

<div class="m-[var(--section-spacing)] relative activity-section">
    <div class="container-1320 mx-auto">
        <h2 class="text-center text-6xl">
            {{ $layout_settings && $layout_settings[1] && $layout_settings[1]->value?$layout_settings[1]->value:"Most Popular Activities" }}
        </h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-xl font-medium"
        >
            {{ $layout_settings && $layout_settings[2] && $layout_settings[2]->value?$layout_settings[2]->value:"Find and book a great experience." }}
        </p>
    </div>
    <div
        class="container-1320 mx-auto grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 md:mt-14"
    >
        @foreach ($activities as $activity)
            <div
                class="text-center">
                <figure class="pt-[139%] relative">
                    @if ($activity->defaultImage)
                        <a href="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $activity->user_id . '-gallery' . DIRECTORY_SEPARATOR . $activity->defaultImage->image->image) }}">
                            <img
                                src="{{ Storage::url(DIRECTORY_SEPARATOR . 'user-' . $activity->user_id . '-gallery' . DIRECTORY_SEPARATOR . $activity->defaultImage->image->image) }}"
                                alt=""
                                class=" absolute top-0 left-0 rounded-[150px] object-cover mx-auto w-full h-full"
                                srcset=""
                            />

                        </a>
                    @else
                    <div  class="absolute top-0 left-0 rounded-[150px] object-cover mx-auto bg-[rgba(var(--primary-color-20),1)]  w-full h-full"></div>
                    @endif
                </figure>
                <div class="pt-6">
                    <h3 class="text-2xl">
                        <a
                            class="hover:text-[rgb(var(--primary-color-100))]"
                            href="{{ '/explore/' . $seoActivitySlug . '/' . $activity->slug }}"
                        >{{ $activity->name }}
                        </a>
                    </h3>
                    <p class="text-base-40 text-lg mt-1">
                        {{ $activity->trips_count }} {{ $activity->trips_count>1?'tours':'tour' }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a
            class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6
            {{ $style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value=='filled'?'border-2 text-[rgba(var(--button-font-color),1)] bg-[rgba(var(--button-bg-color),1)] border-[rgba(var(--button-border-color),1)] hover:bg-[rgba(var(--button-hover-bg-color),1)] hover:text-[rgba(var(--button-hover-font-color),1)] hover:border-[rgba(var(--button-hover-border-color),1)]':'border-2 text-[rgba(var(--button-hover-font-color),1)] bg-[rgba(var(--button-hover-bg-color),1)] border-[rgba(var(--button-hover-border-color),1)] hover:bg-[rgba(var(--button-bg-color),1)] hover:text-[rgba(var(--button-font-color),1)] hover:border-[rgba(var(--button-border-color),1)]' }}"
            href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:'#' }}"
        >
            {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value?$layout_settings[4]->value:"View All Activites" }}
        </a
        >
    </div>
</div>
