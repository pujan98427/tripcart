<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --titleFontSize: {{ $style_settings && $style_settings[2] && $style_settings[2]->options ? $style_settings[2]->options->title->value . "px" : "40px" }};
        --descriptionFontSize: {{ $style_settings && $style_settings[2] && $style_settings[2]->options ? $style_settings[2]->options->description->value . "px" : "18px" }};
    }
    [id='userBlockLayout-{{ $componentIndex }}'][alignment='right']
        .about-alignment {
        flex-direction: column-reverse;
    }
    [id='userBlockLayout-{{ $componentIndex }}'][alignment='left']
        .about-alignment {
        flex-direction: column-reverse;
    }
    @media (min-width: 767px) {
        [id='userBlockLayout-{{ $componentIndex }}'][alignment='right']
            .about-alignment {
            flex-direction: row-reverse;
        }
        [id='userBlockLayout-{{ $componentIndex }}'][alignment='left']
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
    <div class="bg-primary-10 mx-5 rounded-[32px] py-6 md:py-14">
        <div
            class="container-1320 mx-auto flex items-center about-section-alignment flex-col md:flex-row gap-10 md:gap-24"
        >
            <div class="flex-1">
                <h2 class="text-[clamp(28px,5vw,_var(--titleFontSize))]/[1.3]">
                    {{ $layout_settings && $layout_settings[3] && $layout_settings[3]->value ? $layout_settings[3]->value : " Embark on Your Next Adventure: Where Every Journey Begins!" }}
                </h2>
                <div class="space-y-6 mt-6 text-lg">
                    @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
                        <p>{{ $layout_settings[4]->value }}</p>
                    @else
                        <div>
                            <p
                                class="text-[clamp(16px,45.07vw,_var(--descriptionFontSize))]"
                            >
                                Start your next adventure with Travel Engine –
                                your ultimate travel companion. Let your
                                wanderlust soar! Start exploring today and let
                                unforgettable experiences await!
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
                    {{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value ? $layout_settings[5]->value : "Plan Your Trip" }}
                </a>
            </div>
            <figure class="md:basis-[561px]">
                @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->options->image->value)
                    <img
                        class="max-h-[450px] w-full h-full object-cover rounded-3xl"
                        src="{{ $layout_settings[0]->options->image->value->path }}"
                        alt="{{ $layout_settings[0]->options->image->value->alt_text }}"
                    />
                @else
                    <div
                        class="bg-[rgba(var(--primary-color-100),0.2)] md:h-[450px] w-full object-cover rounded-3xl"
                    ></div>
                @endif
            </figure>
        </div>
    </div>
</div>
