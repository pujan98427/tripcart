@if ($style_settings && $style_settings[0] && $style_settings[0]->value)
    <style>
        {{ $style_settings[0]->value }}
    </style>
@endif
<div id="userBlockLayout-{{ $componentIndex }}" class=" footer top-footer-two m-[var(--section-spacing)] top-footer-img">
    @if ($showImage)
        @if ($footerImage)
            <img loading="lazy" src="{{ \Agent::isMobile() && $footerImage->mobile_thumbnail ? $footerImage->mobile_thumbnail : $footerImage->path }}"
                class="w-full object-cover"
                alt="{{ $footerImage->alt_text }}"
                width="{{ $footerImage->width }}"
                height="{{ $footerImage->height }}"
                srcset="" 
            />
        @else
            <img loading="lazy" src="{{ \Agent::isMobile() ? asset('images/footer/TopFooterTwoMobile.png') : asset('images/footer/TopFooterTwo.png') }}" class="w-full object-cover" alt="default footer image" width="{{ \Agent::isMobile() ? 414  : 1440 }}" 
            height="{{ \Agent::isMobile() ? 121 :  418 }}" />
        @endif
    @endif
</div>