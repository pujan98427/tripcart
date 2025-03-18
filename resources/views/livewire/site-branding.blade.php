<style>
    .trip_cart_Title {
        --logoMaxWidth: {{ $site_logo_width }}px;
    }
</style>
<div
    class="{{ $site_logo || $show_site_title || $show_site_tagline ? "" : "hidden" }}"
>
    @if ($site_logo || $show_site_title || $show_site_tagline)
        <div
        class="trip_cart_Title site-branding gap-4 {{ $centered ? 'text-center' : (!$centered && $show_site_title && $site_title ? 'flex flex-col md:items-center md:flex-row' : 'flex') }}"

        >
            @if ($site_logo)
                <a
                    aria-label="brand-logo"
                    class="inline-block max-w-[var(--logoMaxWidth)]"
                    href="{{ $location }}"
                >
                    <img
                        class="mx-auto transition-all duration-300 ease-in-out {{ $sticky_menu ? "max-w-[var(--siteNavigationStickyLogoWidth)]" : "max-h-none" }}"
                        loading="lazy"
                        src="{{ $site_logo }}"
                        alt="Site Logo"
                        width="{{ $site_logo_width }}px;"
                        height="40px"
                        crossOrigin ="anonymous"
                    />
                </a>
            @endif

            <div class="">
                <p class="leading-none">
                    @if ($show_site_title && $site_title)
                        <a
                            class="{{ $sticky_menu ? "text-base-100" : "text-[rgb(var(--siteTitleColor))]" }} leading-none font-semibold text-[clamp(24px,5vw,var(--siteTitleFontSize))]"
                            aria-label="link"
                            href="{{ trailSlash($location) }}"
                        >
                            {{ $site_title }}
                        </a>
                    @endif
                </p>
                @if ($show_site_tagline && $site_tagline)
                    <p
                        class="mt-1.5 {{ $sticky_menu ? "text-base-800" : "text-[rgb(var(--siteTaglineColor))]" }} text-[clamp(14px,5vw,var(--siteTaglineFontSize))]"
                    >
                        {{ $site_tagline }}
                    </p>
                @endif
            </div>
        </div>
    @endif
</div>
