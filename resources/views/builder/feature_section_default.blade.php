@vite('resources/scss/font-awesome.scss')
<style>
     [id="userBlockLayout-{{$componentIndex}}"] {
        --titleFontSize: {{$style_settings && $style_settings[0] && $style_settings[0]->options ? $style_settings[0]->options->title->value.'px':'16px'}};
        --descriptionFontSize: {{$style_settings && $style_settings[0] && $style_settings[0]->options ? $style_settings[0]->options->description->value.'px':'16px'}};
    }
</style>

@if ($layout_settings[3] && $layout_settings[3]->value)
    <style>
        [id="userBlockLayout-{{$componentIndex}}"]{{ $layout_settings[3]->value }}
    </style>
@endif

<div id="userBlockLayout-{{$componentIndex}}" class="mt-10 md:mt-24 relative feature-section">
    @if ($layout_settings && $layout_settings[2] && $layout_settings[2]->features)
        <div class="container-1320 mx-auto grid md:grid-cols-3 gap-10 md:gap-20">
            @foreach ($layout_settings[2]->features as $feature)
                <div class="text-center">
                    @php
                        //change hex to rgb
                        $hex = $feature[1] && $feature[1]->value ?$feature[1]->value:'#000000';
                        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
                        $rgb = "$r, $g, $b";
                    @endphp
                    <span
                        class="inline-flex items-center feature-icon justify-center rounded-lg w-[70px] h-[70px] text-[rgb(var(--iconColor))] bg-[rgba(var(--iconColor),0.1)]"
                        style="--iconColor:{{ $rgb }}"
                    >
                        <i class="fas fa-{{$feature[0] && $feature[0]->value ?$feature[0]->value:'plane-up'}}"></i>
                    </span>
                    <h2 class="text-[clamp(1.375rem,calc(1.375rem_+_((1vw_-_7.68px)_*_0.1736)),_var(--titleFontSize))] mt-4 md:mt-8">
                        {{ $feature[2] && $feature[2]->value ?$feature[2]->value:'Best Price Guarantee' }}
                    </h2>
                    <p class="mt-2 text-[clamp(16px,0.284vw_+_0.898rem,_var(--descriptionFontSize))]">
                        {{ $feature[3] && $feature[3]->value ? $feature[3]->value:'Discover diverse destinations tailored to your interests through our user-friendly platform.' }}
                    </p>
                </div>
            @endforeach
        </div>
    @endif
</div>
