<style>
    #userBlockLayout-{{ $componentIndex }} {
        --titleFontSize: {{ $style_settings && $style_settings[2] && $style_settings[2]->options ? $style_settings[2]->options->title->value . "px" : "40px" }};
        --descriptionFontSize: {{ $style_settings && $style_settings[2] && $style_settings[2]->options ? $style_settings[2]->options->description->value . "px" : "18px" }};
    }
    #userBlockLayout-{{ $componentIndex }}[alignment='right']
        .about-alignment {
        flex-direction: column-reverse;
    }
    #userBlockLayout-{{ $componentIndex }}[alignment='left'] .about-alignment {
        flex-direction: column;
    }
    @media (min-width: 767px) {
        #userBlockLayout-{{ $componentIndex }}[alignment='right']
            .about-alignment {
            flex-direction: row-reverse;
        }
        #userBlockLayout-{{ $componentIndex }}[alignment='left']
            .about-alignment {
            flex-direction: row;
        }
    }
</style>

@if ($style_settings && $style_settings[7] && $style_settings[7]->value)
    <style>
        {{ $style_settings[7]->value }}
    </style>
@endif
@php
    $animation = $style_settings && $style_settings[3] && $style_settings[3]->value ? $style_settings[3]->value : "none";
    $animationSpeed = $style_settings && $style_settings[4] && $style_settings[4]->value ? $style_settings[4]->value : "slow";
    $animationDelay = $style_settings && $style_settings[5] && $style_settings[5]->value ? floatval($style_settings[5]->value) : 0;
    $imageAnimation = $style_settings && $style_settings[6] && $style_settings[6]->value ? $style_settings[6]->value : "none";
@endphp
<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="m-[var(--section-spacing)] relative about-section about-one"
    alignment="{{ $style_settings && $style_settings[0] && $style_settings[0]->value ? $style_settings[0]->value : "left" }}"
>
    <div
        class="container-1320 mx-auto flex flex-col-reverse md:flex-row items-center flex-wrap gap-6 lg:gap-24 about-alignment"
    >
        <figure class="md:max-w-[572px] flex-1 thumbnail-wrapper">
            @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->options->image->value)
                <div
                    class="max-md:max-h-[350px] rounded-lg max-md:overflow-hidden {{ $imageAnimation == 'none' ? '' : $imageAnimation . '-animation' }} {{ $imageAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($imageAnimation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                >
                    <img
                        loading="lazy"
                        class="md:max-h-[672px] max-w-[426px] w-full h-full object-cover object-center rounded-lg md:rounded-full primary"
                        src="{{ $layout_settings[0]->options->image->value->path }}"
                        alt="{{ $layout_settings[0]->options->image->value->alt_text }}"
                        width="{{ $layout_settings[0]->options->image->value->width }}"
                        height="{{ $layout_settings[0]->options->image->value->height }}"
                    />
                </div>
            @else
                <img
                    loading="lazy"
                    src="/images/blocks/about/about-1.jpg"
                    alt="about fallback image"
                    class="rounded-full primary-fallback-img"
                    width="426"
                    height="600"
                />
            @endif
            <div
                class="border-8 border-white max-w-[256px] relative rounded-full h-[300px] md:h-[354px] -mt-[34%] md:-mt-[50%] mx-auto md:ml-auto {{ $imageAnimation == 'none' ? '' : $imageAnimation . '-animation' }} {{ $imageAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($imageAnimation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
            >
                @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->options->image->value)
                    <img
                        loading="lazy"
                        class="w-full h-full object-cover rounded-full secondary"
                        src="{{ $layout_settings[1]->options->image->value->path }}"
                        alt="{{ $layout_settings[1]->options->image->value->alt_text }}"
                        width="{{ $layout_settings[1]->options->image->value->width }}"
                        height="{{ $layout_settings[1]->options->image->value->height }}"
                    />
                @else
                    <img
                        loading="lazy"
                        src="/images/blocks/about/about-2.jpg"
                        alt="about fallback image"
                        class="rounded-full secondary-fallback-img"
                        width="240"
                        height="332"
                    />
                @endif
            </div>
        </figure>
        <div class="flex-1">
            @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                <h2
                    class="text-5xl md:[font-size:var(--titleFontSize,40px)] about-title {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                >
                    {{ $layout_settings[3]->value }}
                </h2>
            @endif
            @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
           
                <p class=" mt-6 textarea-content text-tc_sm md:[font-size:var(--descriptionFontSize,18px)] about-description {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layout_settings[4]->value)) !!}
                </p>
           
                @endif
            @if ($layout_settings && $layout_settings[5] && $layout_settings[5]->value)
                @if ($animation != 'none') <div class="{{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}" @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*2 }}ms;" @endif> @endif  
                    <x-button
                        link="true"
                        href="{{$layout_settings && $layout_settings[6] && $layout_settings[6]->value ? $layout_settings[6]->value :'javascript:void(0);'}}"
                        outline="{{$style_settings && $style_settings[1] && $style_settings[1]->value && $style_settings[1]->value == 'ghost'}}"
                        class="inline-block mt-10 py-3.5 px-6 section-btn"
                    >
                        {{ $layout_settings[5]->value }}
                    </x-button>
                @if ($animation != 'none') </div> @endif
            @endif
        </div>
    </div>
</div>
