<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --titleFontSize: {{ $style_settings && $style_settings[0] && $style_settings[0]->options ? $style_settings[0]->options->title->value . "px" : "16px" }};
        --descriptionFontSize: {{ $style_settings && $style_settings[0] && $style_settings[0]->options ? $style_settings[0]->options->description->value . "px" : "16px" }};
    }
</style>

@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif

@php
    $animation = $style_settings && $style_settings[1] && $style_settings[1]->value ? $style_settings[1]->value : "none";
    $animationSpeed = $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value : "slow";
    $animationDelay = $style_settings && $style_settings[3] && $style_settings[3]->value ? floatval($style_settings[3]->value) : 0;
    $cardAnimation = $style_settings && $style_settings[4] && $style_settings[4]->value ? $style_settings[4]->value : "none";
@endphp

<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="mt-10 md:mt-24 relative feature-section {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
>
    @if (($layout_settings && $layout_settings[0] && $layout_settings[0]->value) || ($layout_settings && $layout_settings[1] && $layout_settings[1]->value))
        <div class="container-1320 mx-auto">
            @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->value)
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                >
                    {{ $layout_settings[0]->value }}
                </h2>
            @endif

            @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
          
                <p
                    class="textarea-content mt-2 md:mt-4  text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layout_settings[1]->value)) !!}
                </p>

           
            @endif
        </div>
    @endif

    @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->features)
        <div
            class="container-1320 mx-auto flex flex-wrap justify-center gap-6 sm:gap-x-12 lg:gap-x-[86px] sm:gap-y-12 mt-8 md:mt-14"
        >
            @foreach ($layout_settings[2]->features as $feature)
                <div
                    class="text-center sm:max-w-[calc(50%_-_25px)] lg:max-w-[calc(33.33%_-_58px)] {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
                >
                    @php
                        //change hex to rgb
                        $hex = $feature[1] && $feature[1]->value ? $feature[1]->value : "#000000";
                        [$r, $g, $b] = sscanf($hex, "#%02x%02x%02x");
                        $rgb = "$r, $g, $b";
                    @endphp

                    <span
                        class="inline-flex feature-icon items-center feature-icon justify-center rounded-lg w-[70px] h-[70px] text-[rgb(var(--iconColor))] bg-[rgba(var(--iconColor),0.1)]"
                        style="--iconColor: {{ $rgb }}"
                    >
                        @if ($feature[0] && ($feature[0]->value || $feature[0]->value === "0"))
                            <svg width="18" height="18" viewBox="{{$feature[0]->viewBox}}" fill="currentcolor">
                                <path d="{{$feature[0]->path}}" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        @endif
                    </span>
                    @if ($feature[2] && $feature[2]->value)
                        <h3
                            class="text-2xl md:[font-size:var(--titleFontSize,24px)] feature-title mt-4 md:mt-8"
                        >
                            {{ $feature[2]->value }}
                        </h3>
                    @endif

                    @if ($feature[3] && $feature[3]->value)
                    
                        <p class="mt-2 text-tc_sm md:[font-size:var(--descriptionFontSize,18px)] textarea-content feature-description ">
                            {!! nl2br(e($feature[3]->value)) !!}
                        </p>
                   
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
