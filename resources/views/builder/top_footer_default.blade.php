@if ($style_settings && $style_settings[0] && $style_settings[0]->value)
    <style>
        {{ $style_settings[0]->value }}
    </style>
@endif

<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="footer top-footer-default m-[var(--section-spacing)] top-footer-img"
>
    @if ($showImage)
        @if ($footerImage)
            <img
                loading="lazy"
                src="{{ \Agent::isMobile() && $footerImage->mobile_thumbnail ? $footerImage->mobile_thumbnail : $footerImage->path }}"
                class="w-full object-cover"
                alt="{{ $footerImage->alt_text }}"
                width="{{ $footerImage->width }}"
                height="{{ $footerImage->height }}"
            />
        @else
            <img
                loading="lazy"
                src="{{ \Agent::isMobile() ? asset("images/footer/TopFooterDefaultMobile.png") : asset("images/footer/TopFooterDefault.png") }}"
                class="w-full object-cover"
                alt="Travel Image"
                width="1920"
                height="691"
                title="Travel Image"
                width="{{ \Agent::isMobile() ? 414  : 1440 }}" 
                height="{{ \Agent::isMobile() ? 121 :  418 }}"
            />
        @endif
    @endif
</div>
