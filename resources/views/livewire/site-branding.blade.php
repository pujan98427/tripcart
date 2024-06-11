<div class="trip_cart_Title gap-4 {{ $centered?'text-center':'flex flex-col md:flex-row' }}">
    @if ($site_logo)
        <a class="inline-block" href="{{ $location }}">
            <img
                alt="Travel SaaS Logo"
                class="mx-auto w-full"
                height="56"
                src="{{ $site_logo }}"
                width="{{ $site_logo_width }}"
            />
        </a>
    @endif
    <div class="">
        <p class="text-5xl">
            @if ($show_site_title && $site_title)
                <a class="text-[rgb(var(--siteTitleColor))] text-[clamp(32px,45.07vw,var(--siteTitleFontSize))]"
                    href="{{ $location }}">
                    {{ $site_title }}
                </a>
            @endif
        </p>
        @if ($show_site_tagline && $site_tagline)
            <p class="mt-1.5 text-[rgb(var(--siteTaglineColor))] text-[clamp(14px,45.07vw,var(--siteTaglineFontSize))]">{{ $site_tagline }}</p>
        @endif

    </div>

</div>