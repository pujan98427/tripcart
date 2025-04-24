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

@if ($style_settings && $style_settings[3] && $style_settings[3]->value)
    <style>
        {{ $style_settings[3]->value }}
    </style>
@endif

<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="m-[var(--section-spacing)] relative about-section"
    alignment="{{ $style_settings && $style_settings[0] && $style_settings[0]->value ? $style_settings[0]->value : "left" }}"
>
    <div
        class="container-1320 mx-auto flex items-center gap-10 lg:gap-24 about-alignment"
    >
        <figure class="md:max-w-[572px] flex-1 thumbnail-wrapper">
            @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->options->image->value)
                <img
                    loading="lazy"
                    class="md:max-h-[672px] w-full h-full object-cover rounded-3xl primary"
                    src="{{ $layout_settings[0]->options->image->value->path }}"
                    alt="{{ $layout_settings[0]->options->image->value->alt_text }}"
                    width="{{ $layout_settings[0]->options->image->value->width }}"
                    height="{{ $layout_settings[0]->options->image->value->height }}"
                />
            @else
                <img
                    loading="lazy"
                    src="/images/blocks/about/about-0.jpg"
                    alt="about fallback image"
                    class="rounded-3xl fallback-img"
                    width="572"
                    height="673"
                />
            @endif
        </figure>
        <div class="flex-1">
            @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                <h2
                    class="text-tc_5xl md:[font-size:var(--titleFontSize,40px)] about-title"
                >
                    {{ $layout_settings[3]->value }}
                </h2>
            @endif

           
                @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
                    <p class="mt-6  text-tc_sm md:[font-size:var(--descriptionFontSize,18px)] textarea-content about-description ">
                        {!! nl2br(e($layout_settings[4]->value)) !!}
                    </p>
                @endif
            
            @if ($layout_settings && $layout_settings[5] && $layout_settings[5]->value)
                <x-button
                    link="true"
                    href="{{$layout_settings && $layout_settings[6] && $layout_settings[6]->value ? $layout_settings[6]->value :'javascript:void(0);'}}"
                    outline="{{$style_settings && $style_settings[1] && $style_settings[1]->value && $style_settings[1]->value == 'ghost'}}"
                    class="inline-block mt-10 py-3.5 px-6 section-btn"
                >
                    {{ $layout_settings[5]->value }}
                </x-button>
            @endif
        </div>
    </div>
</div>
