@if ($style_settings && $style_settings[0] && $style_settings[0]->value)
    <style>
        {{ $style_settings[0]->value }}
    </style>
@endif

<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="footer m-[var(--section-spacing)] top-footer-img"
>
    @if ($showImage)
        @if ($footerImage)
            <img
                loading="lazy"
                src="{{ $footerImage }}"
                class="w-full object-cover"
                alt=""
                width=""
                height=""
            />
        @else
            <img
                loading="lazy"
                src="{{ asset("images/footer/TopFooterDefault.png") }}"
                class="w-full object-cover"
                alt="Travel Image"
                width="1920"
                height="691"
                title="Travel Image"
                srcset=""
            />
        @endif
    @endif
</div>
