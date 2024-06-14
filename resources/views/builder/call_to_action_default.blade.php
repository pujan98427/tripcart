<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --titleFontSize: {{ $style_settings && $style_settings[1] && $style_settings[1]->options ? $style_settings[1]->options->title->value . "px" : "40px" }};
        --descriptionFontSize: {{ $style_settings && $style_settings[1] && $style_settings[1]->options ? $style_settings[1]->options->description->value . "px" : "18px" }};
    }

    [id='userBlockLayout-{{ $componentIndex }}']
        [alignment='left']
        .cta-alignment {
        text-align: left;
    }
    [id='userBlockLayout-{{ $componentIndex }}']
        [alignment='center']
        .cta-alignment {
        text-align: center;
        margin: 0 auto;
    }
    [id='userBlockLayout-{{ $componentIndex }}']
        [alignment='right']
        .cta-alignment {
        text-align: right;
        margin-left: auto;
    }
</style>

@if ($style_settings && $style_settings[2] && $style_settings[2]->value)
    <style>
        {{ $style_settings[2]->value }}
    </style>
@endif

<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="container-1320 mx-auto cta"
>
    <div
        class="m-[var(--section-spacing)] relative rounded-[32px] cta"
        alignment="{{ $style_settings && $style_settings[0] && $style_settings[0]->value ? $style_settings[0]->value : "center" }}"
    >
        <div
            class="relative overflow-hidden rounded-[32px] bg-fixed bg-cover"
            style="{{ $layout_settings[0]->options->image->value && $layout_settings[0]->options->image->value->path ? "background-image: url(" . $layout_settings[0]->options->image->value->path . ");" : "background-image:url(/images/static/hero_bg.jpg)" }}"
        >
            <div
                class="relative bg-[linear-gradient(90deg,rgba(0,0,0,0.8)_0%,rgba(0,0,0,0)_69.03%)] rounded-[32px]"
            >
                <div class="relative container-1320 mx-auto py-32 text-center">
                    <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                    <div class="relative max-w-[874px] cta-alignment" style="">
                        <h2
                            class="text-[clamp(28px,5vw,_var(--titleFontSize))]/[1.3] text-[rgb(var(--white-color))]"
                        >
                            {{ $layout_settings && $layout_settings[2] && $layout_settings[2]->value ? $layout_settings[2]->value : "Embark on Your Next Adventure: Where Every Journey Begins!" }}
                        </h2>
                        <div
                            class="space-y-6 mt-6 text-[rgb(var(--white-color))] text-lg"
                        >
                            @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                                <p
                                    class="text-[clamp(16px,45.07vw,_var(--descriptionFontSize))]"
                                >
                                    {{ $layout_settings[3]->value }}
                                </p>
                            @else
                                <p
                                    class="text-[clamp(16px,45.07vw,_var(--descriptionFontSize))]"
                                >
                                    Start your next adventure with Travel Engine
                                    – your ultimate travel companion. Let your
                                    wanderlust soar! Start exploring today and
                                    let unforgettable experiences await!
                                </p>
                            @endif
                        </div>
                        <a
                            href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value ? $layout_settings[5]->value : "#" }}"
                            class="inline-block rounded-lg mt-8 font-medium transition-all bg-[rgb(var(--white-color))] text-base-70 hover:bg-[rgb(var(--button-hover-bg-color))] hover:text-[rgb(var(--button-hover-font-color))] border-2 py-3.5 px-6"
                        >
                            {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value ? $layout_settings[4]->value : "Plan Your Trip" }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
