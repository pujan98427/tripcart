<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --titleFontSize: {{ $style_settings && $style_settings[0] && $style_settings[0]->options ? $style_settings[0]->options->title->value . "px" : "16px" }};
    }
</style>

@if ($style_settings && $style_settings[5] && $style_settings[5]->value)
    <style>
        {{ $style_settings[5]->value }}
    </style>
@endif
@php
    $animation = $style_settings && $style_settings[1] && $style_settings[1]->value ? $style_settings[1]->value : "none";
    $animationSpeed = $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value : "slow";
    $animationDelay = $style_settings && $style_settings[3] && $style_settings[3]->value ? floatval($style_settings[3]->value) : 0;
    $imageAnimation = $style_settings && $style_settings[4] && $style_settings[4]->value ? $style_settings[4]->value : "none";
@endphp
<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="m-[var(--section-spacing)] relative partner-section"
>
    <div class="container-1320 mx-auto">
        @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->value)
            <h2
                class="text-center relative before:content-[''] before:absolute before:top-[50%] before:-translate-y-[50%] before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:z-[0] section-title {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
            >
                <span
                    class="bg-[rgb(var(--white-color))] relative text-[clamp(16px,5vw,_var(--titleFontSize))] inline-block px-6"
                >
                    {{ $layout_settings[0]->value }}
                </span>
            </h2>
        @endif

        @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->features)
            <div
                class="flex items-center justify-center flex-wrap gap-8 md:gap-x-[100px] md:gap-y-[32px] mt-8"
            >
                @foreach ($layout_settings[1]->features as $index => $brand)
                    <div class="max-w-[245px] {{ $imageAnimation == 'none' ? '' : $imageAnimation . '-animation' }} {{ $imageAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($imageAnimation != 'none') style="--animation-delay: {{ $animationDelay*($index+1) }}ms;" @endif
                    >
                        @if ($brand[0] && $brand[0]->value)
                            <figure class="thumbnail">
                                <a
                                    aria-label="link"
                                    href="{{ $brand[2]->value ?: "#" }}"
                                    target="_blank"
                                >
                                    <img
                                        loading="lazy"
                                        src="{{ $brand[0]->value->path }}"
                                        class=""
                                        alt="{{ $brand[1]->value }}"
                                        width="{{ property_exists($brand[0]->value,'width')? $brand[0]->value->width : '190' }}"
                                        height="{{ property_exists($brand[0]->value,'height')? $brand[0]->value->height : '35' }}"
                                        srcset=""
                                    />
                                </a>
                            </figure>
                        @else
                            <figure class="fallback-img">
                                <img
                                    loading="lazy"
                                    src="{{ "/images/blocks/clientandpartner/" . strval($index) . ".svg" }}"
                                    alt="associated  fallback image"
                                    width="190"
                                    height="35"
                                    class="rounded-lg"
                                />
                            </figure>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div
                class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 md:gap-x-[100px] md:gap-y-[32px] mt-8"
            >
                @for ($i = 0; $i < 6; $i++)
                    <div>
                        <figure class="w-full h-full fallback-img">
                            <div
                                class="rounded-lg w-full bg-[rgba(var(--primary-color-100),0.2)] h-full md:aspect-square"
                            ></div>
                        </figure>
                    </div>
                @endfor
            </div>
        @endif
    </div>
</div>
