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
                class="relative rounded-[32px] bg-gradient"
                style="background:rgba(0,0,0,calc({{ $layout_settings && $layout_settings[0] &&  $layout_settings[0]->options &&  $layout_settings[0]->options->image &&  $layout_settings[0]->options->image->opacity ? $layout_settings[0]->options->image->opacity : 80 }}%));"
            >
                <div class="relative container-1320 mx-auto py-16 md:py-32 text-center">
                    <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                    <div class="relative max-w-[874px] cta-alignment" style="">
                        @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value )
                            <h2 class="text-[clamp(28px,5vw,_var(--titleFontSize))]/[1.3] text-[rgb(var(--white-color))] cta-title" >
                                {{ $layout_settings[2]->value }}
                            </h2>
                        @endif
                        <div
                            class="space-y-6 mt-6 text-[rgb(var(--white-color))]  "
                        >
                            @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                                <p
                                    class="text-[clamp(16px,5vw,_var(--descriptionFontSize))] cta-description"
                                >
                                    {{ $layout_settings[3]->value }}
                                </p>
                            @endif
                        </div>
                        @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
                            <x-button link="true" href="{{$layout_settings && $layout_settings[5] && $layout_settings[5]->value ? $layout_settings[5]->value :'javascript:void(0);'}}" outline="true" class=" inline-block mt-8 py-3.5 px-6 !border-none [&:not(:hover)]:!text-[rgb(var(--base-color-80))] cta-btn">
                                {{ $layout_settings[4]->value }}
                            </x-button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
