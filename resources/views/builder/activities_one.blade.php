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
<div class="m-[var(--section-spacing)] relative activity-section activity-one">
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
    <div
        class="container-1320 mx-auto grid grid-cols-2 lg:grid-cols-4 gap-5 md:gap-[22px] mt-8 md:mt-14"
    >
        @foreach ($activities as $index => $activity)
            <div
                class="border border-base-30 rounded-[32px]  p-6 shadow-[0_0_0_0px_#00000000] hover:shadow-[16px_32px_40px_0px_#00000014] transition-all duration-300 ease-in-out {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
            >
                <figure class="act-thumbnail">
                    <a
                        href="{{ '/' . $seoActivitySlug . '/' . $activity->slug . '/' }}"
                        aria-label="link"
                    >
                        @if ($activity->defaultImage)
                            <img
                                loading="lazy"
                                @if($activity->defaultImage->image->mobile_thumbnail)
                                    src="{{$activity->defaultImage->image->mobile_thumbnail}}"
                                @else
                                    src="{{ DIRECTORY_SEPARATOR . $activity->defaultImage->image->full_path }}"
                                @endif
                                alt="{{ $activity->defaultImage->image->alt_text }}"
                                width="{{ $activity->defaultImage->image->width }}"
                                height="{{ $activity->defaultImage->image->height }}"
                                class="rounded-2xl object-cover w-[72px] h-[72px]"
                                srcset=""
                            />
                        @else
                            <img
                                loading="lazy"
                                src="{{ "/images/blocks/activities/activities-1.jpg" }}"
                                alt="activity fallback image"
                                width="72"
                                height="72"
                                class="w-[72px] h-[72px] rounded-2xl"
                            />
                        @endif
                    </a>
                </figure>
                <div class="pt-6">
                    <h3 class="text-tc_lg act-title">
                        <a
                            aria-label="link"
                            class="hover:text-[rgb(var(--primary-color-100))]"
                            href="{{ '/' . $seoActivitySlug . '/' . $activity->slug . '/' }}"
                        >
                            {{ $activity->name }}
                        </a>
                    </h3>
                    <p class="text-tc_sm mt-1 act-description">
                        {{ $activity->trips_count }}
                        {{ $activity->trips_count > 1 ?  $translations['tours']  :  $translations['tour'] }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
    @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto px-4 {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
        @if ($animation != 'none') style="--animation-delay: {{ $animationDelay }}ms;" @endif
    >
            <x-button
                link="true"
                href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:'#' }}"
                outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                class="inline-block relative w-full overflow-hidden py-3.5 px-6 section-btn"
            >
                {{ $layout_settings[4]->value }}
            </x-button>
        @endif
    </div>
</div>
