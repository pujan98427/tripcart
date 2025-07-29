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

@if ($style_settings && $style_settings[5] && $style_settings[5]->value)
    <style>
        {{ $style_settings[5]->value }}
    </style>
@endif
@php
    $animation = $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value : "none";
    $animationSpeed = $style_settings && $style_settings[3] && $style_settings[3]->value ? $style_settings[3]->value : "slow";
    $animationDelay = $style_settings && $style_settings[4] && $style_settings[4]->value ? floatval($style_settings[4]->value) : 0;
@endphp
<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="container-1320 mx-auto cta"
>
    <div
        class="m-[var(--section-spacing)] relative rounded-[32px] cta"
        alignment="{{ $style_settings && $style_settings[0] && $style_settings[0]->value ? $style_settings[0]->value : "center" }}"
    >
        <div
            class="relative overflow-hidden rounded-[32px] lazy-bg {{ \Agent::is('iPhone') && \Agent::is('Mobile') ? 'bg-scroll' : 'bg-fixed' }} bg-cover" 
            data-bg="{{ $thumbnail ? $thumbnail : '' }}"
        >
            <div
                class="relative rounded-[32px] bg-gradient "
                style="background:rgba(0,0,0,calc({{ $layout_settings && $layout_settings[0] &&  $layout_settings[0]->options &&  $layout_settings[0]->options->image &&  $layout_settings[0]->options->image->opacity ? $layout_settings[0]->options->image->opacity : 80 }}%));"
            >
                <div class="relative container-1320 mx-auto py-16 md:py-32 text-center">
                    <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                    <div class="relative max-w-[874px] cta-alignment" style="">
                        @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value )
                            <h2 class="text-tc_4xl md:[font-size:var(--titleFontSize,40px)] text-[rgb(var(--white-color))] cta-title {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}" 
                                @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                            >
                                {{ $layout_settings[2]->value }}
                            </h2>
                        @endif
                       
                            @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                            
                                <p
                                    class="cta-description  textarea-content  text-tc_sm md:[font-size:var(--descriptionFontSize,18px)] mt-6 text-[rgb(var(--white-color))] {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                                >
                                    {!! nl2br(e($layout_settings[3]->value)) !!}
                                </p>
                            @endif
                        
                    
                        @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
                            @if ($animation != 'none') <div class="{{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}" @if ($animation != 'none') style="--animation-delay: {{ $animationDelay }}ms;" @endif> @endif
                                <x-button link="true" href="{{$layout_settings && $layout_settings[5] && $layout_settings[5]->value ? $layout_settings[5]->value :'javascript:void(0);'}}" outline="true" class=" inline-block mt-8 py-3.5 px-6 !border-none [&:not(:hover)]:!text-[rgb(var(--base-color-80))] cta-btn">
                                    {{ $layout_settings[4]->value }}
                                </x-button>
                            @if ($animation != 'none') </div> @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
