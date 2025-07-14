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
                    class="inline-block md:flex-shrink-0 {{ $sticky_menu ? "" : "max-w-[var(--logoMaxWidth)]" }}"
                    href="{{ $show_link_logo ? $link_logo_url : $location }}"
                    target="{{ $show_link_logo && $link_logo_url ? '_blank' : '_self' }}"
                    {{ $show_link_logo ? 'rel="noopener noreferrer nofollow"' : '' }}
                >
                    <img
                        class="md:mx-auto transition-all duration-300 ease-in-out {{ $sticky_menu ? "max-w-[var(--siteNavigationStickyLogoWidth)]" : "" }}"
                        loading="lazy"
                        src="{{ $site_logo }}"
                        alt="Site Logo"
                        width="{{ $site_logo_width }}px"
                        height="40px"
                    />
                </a>
            @endif
            @if ($show_site_title || $show_site_tagline)
                <div>
                    <p class="leading-none">
                        @if ($show_site_title && $site_title)
                            <a
                                class="{{ $sticky_menu ? "text-base-100" : "text-[rgb(var(--siteTitleColor))]" }} leading-none font-semibold  text-tc_3xl md:[font-size:var(--siteTitleFontSize)]"
                                aria-label="link"
                                href="{{ $show_link_logo ? $link_logo_url : trailSlash($location)  }}"
                                target="{{ $show_link_logo && $link_logo_url ? '_blank' : '_self' }}"
                                {{ $show_link_logo ? 'rel="noopener noreferrer nofollow"' : '' }}
                            >
                                {{ $site_title }}
                            </a>
                        @endif
                    </p>
                    @if ($show_site_tagline && $site_tagline)
                        <p
                            class="mt-1.5 {{ $sticky_menu ? "text-base-800" : "text-[rgb(var(--siteTaglineColor))]" }} text-tc_xs md:[font-size:var(--siteTaglineFontSize)]"
                        >
                            {{ $site_tagline }}
                        </p>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
