<style>
    .trip_cart_Title {
        --logoMaxWidth: {
                {
                $site_logo_width
            }
        }

        px;
    }
</style>
<div class="{{ ($site_logo || $show_site_title || $show_site_tagline) ? '' : 'hidden' }}">
    @if ($site_logo || $show_site_title || $show_site_tagline)
        @php
            // Determine if we're on the 'agency.home' route for conditional <h1> vs <div>
            $isAgencyHome = Route::currentRouteName() === 'agency.home' && !$sticky_menu;
            $baseClass = $centered ? 'text-center' : (!$centered && $show_site_title && $site_title ? 'flex flex-col gap-4 md:items-center md:flex-row' : 'flex');
        @endphp
        
        @if ($isAgencyHome)
            <h1 class="trip_cart_Title site-branding {{ $baseClass }}">
        @else
            <div class="trip_cart_Title site-branding gap-4 {{ $baseClass }}">
        @endif

            @if ($site_logo)
                <a aria-label="brand-logo" class="inline-block max-w-[var(--logoMaxWidth)]" href="{{ $location }}">
                    <img class="mx-auto transition-all duration-300 ease-in-out {{ $sticky_menu ? 'max-h-[50px]' : 'max-h-none' }}" loading="lazy" src="{{ $site_logo }}" alt="Site Logo"
                         width="{{ $site_logo_width }}px;" height="auto" />
                </a>
            @endif

            <div>
                <p class="leading-none">
                    @if ($show_site_title && $site_title)
                        <a class="{{ $sticky_menu ? 'text-base-100' : 'text-[rgb(var(--siteTitleColor))]' }} leading-none font-semibold text-[clamp(24px,5vw,var(--siteTitleFontSize))]" aria-label="link" href="{{ $location }}">
                            {{ $site_title }}
                        </a>
                    @endif
                </p>
                
                @if ($show_site_tagline && $site_tagline)
                    <p class="mt-1.5 {{ $sticky_menu ? 'text-base-800' : 'text-[rgb(var(--siteTaglineColor))]' }} text-[clamp(14px,5vw,var(--siteTaglineFontSize))]">
                        {{ $site_tagline }}
                    </p>
                @endif
            </div>

        @if ($isAgencyHome)
            </h1>
        @else
            </div>
        @endif
    @endif
</div>
