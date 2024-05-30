<div class="trip_cart_Title {{ $centered?'text-center':'' }}">
    @if ($site_logo)
        <a class="inline-block" href="{{ $location }}">
            <img
                alt="Travel SaaS Logo"
                class="mx-auto w-full"
                height="56"
                src="{{ $site_logo }}"
                width="246"
            />
        </a>
    @endif
    <h1 class="text-5xl">
        @if ($show_site_title && $site_title)
            <a class="text-[rgb(var(--siteTitleColor))] text-[clamp(32px,45.07vw,var(--siteTitleFontSize))]"
                href="{{ $location }}">
                {{ $site_title }}
            </a>
        @endif
    </h1>
    @if ($show_site_tagline && $site_tagline)
        <p class="mt-1.5 text-[rgb(var(--siteTaglineColor))] text-[clamp(14px,45.07vw,var(--siteTaglineFontSize))]">{{ $site_tagline }}</p>
    @endif

</div>