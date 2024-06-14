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
        class="container-1320 mx-auto flex flex-col-reverse md:flex-row items-center flex-wrap gap-10 md:gap-24 about-alignment"
    >
        <figure class="md:basis-[572px] w-full">
            @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->options->image->value)
                <img
                    class="md:max-h-[672px] max-w-[426px] w-full h-full object-cover rounded-full"
                    src="{{ $layout_settings[0]->options->image->value->path }}"
                    alt="{{ $layout_settings[0]->options->image->value->alt_text }}"
                />
            @else
                <div
                    class="bg-[rgba(var(--primary-color-100),0.2)] max-w-[426px] h-[500px] md:h-[672px] w-full object-cover rounded-full"
                ></div>
            @endif
            <div
                class="hidden md:block border-8 border-white max-w-[256px] relative rounded-full h-[354px] ml-auto"
            >
                @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->options->image->value)
                    <img
                        class="w-full h-full object-cover rounded-full"
                        src="{{ $layout_settings[1]->options->image->value->path }}"
                        alt="{{ $layout_settings[1]->options->image->value->alt_text }}"
                    />
                @else
                    <div
                        class="bg-[rgba(var(--primary-color-100),0.2)] w-full h-full object-cover rounded-full"
                    ></div>
                @endif
            </div>
        </figure>
        <div class="flex-1">
            <h2 class="text-[clamp(28px,5vw,_var(--titleFontSize))]/[1.3]">
                {{ $layout_settings && $layout_settings[3] && $layout_settings[3]->value ? $layout_settings[3]->value : "Unleashing the Power of Your Wanderlust" }}
            </h2>
            <div
                class="space-y-6 mt-6 text-[clamp(16px,45.07vw,_var(--descriptionFontSize))]"
            >
                @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
                    <p>{{ $layout_settings[4]->value }}</p>
                @else
                    <div>
                        <p>
                            Welcome to Travel Engine, where every journey is an
                            exploration of passion, discovery, and the boundless
                            beauty our world has to offer. Established with the
                            vision of simplifying travel, we are not just a
                            travel agency; we are your ultimate partner in
                            crafting unforgettable experiences.
                        </p>
                        <p>
                            Welcome to Travel Engine, where every journey is an
                            exploration of passion, discovery, and the boundless
                            beauty our world has to offer. Established with the
                            vision of simplifying travel, we are not just a
                            travel agency; we are your ultimate partner in
                            crafting unforgettable experiences.
                        </p>
                    </div>
                @endif
            </div>
            <a
                href="{{ $layout_settings && $layout_settings[6] && $layout_settings[6]->value ? $layout_settings[6]->value : "#" }}"
                class="inline-block group rounded-lg mt-10 py-3.5 px-6 {{
                    $style_settings && $style_settings[1] && $style_settings[1]->value && $style_settings[1]->value == "filled" ? "border-2 text-[rgba(var(--button-font-color),1)] bg-[rgba(var(--button-bg-color),1)] border-[rgba(var(--button-border-color),1)] hover:bg-[rgba(var(--button-hover-bg-color),1)] hover:text-[rgba(var(--button-hover-font-color),1)] hover:border-[rgba(var(--button-hover-border-color),1)]" : "border-2 text-[rgba(var(--button-hover-font-color),1)] bg-[rgba(var(--button-hover-bg-color),1)] border-[rgba(var(--button-hover-border-color),1)] hover:bg-[rgba(var(--button-bg-color),1)] hover:text-[rgba(var(--button-font-color),1)] hover:border-[rgba(var(--button-border-color),1)]"
                }}"
            >
                {{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value ? $layout_settings[5]->value : "More About Us" }}
            </a>
        </div>
    </div>
</div>
