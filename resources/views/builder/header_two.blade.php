@section('meta')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $siteFavicon }}">
@endsection
<header id="userBlockLayout-{{$componentIndex}}" class="relative site-header header-two" x-ref="header" >
    <style>
        [id="userBlockLayout-{{$componentIndex}}"] {
                --siteTitleFontSize:{{ $siteTitleFont }};
                --siteTaglineFontSize:{{$siteTaglineFont}};
                --siteNavigationMenuFontSize:{{$siteNavigationMenuFont}};
                --siteNavigationSubMenuWidth:{{$siteNavigationSubMenuWidth}};
                --siteNavigationStickyLogoWidth:{{$siteNavigationStickyLogoWidth}};
                --siteTitleColor:{{ $siteTitleColor }};
                --siteTaglineColor:{{ $siteTaglineColor }};
                --navigationMenuColor:{{ $navigationMenuColor }};
                --navigationSubMenuColor:{{ $navigationSubMenuColor }};
                --topHeaderBackgroundColor:{{ $topBackgroundColor }};
                --headerIconTextColor: {{ $topTextColor}};
                --headerIconColor: {{ $topIconColor}};
                --headerIconTextColor: {{ $topTextColor}};
                --socialIconColor: {{ $topSocialColor}};
                --mainHeaderBackgroundColor:{{ $mainBackgroundColor }};
                --mainHeaderTextColor:{{ $mainBackgroundTextColor }};
                --header-nav-text-color:{{ $navigationMenuColor }};
                --headerButtonBackgroundColor:{{ $buttonBackgroundColor }};
                --headerButtonTextColor:{{ $buttonTextColor }};
            }
    </style>
    @if ($customcss && $customcss->value)
        <style>
            {{ $customcss->value }}
        </style>
    @endif
    @if ($siteLogo || $siteTitle || $siteTagline || $contact_email || $contact_phone || $social_icons)
        <div class="hidden lg:block header-section bg-[rgb(var(--topHeaderBackgroundColor))]">
            <div class="container-1320 mx-auto">
                <div
                    class="flex items-center justify-between flex-wrap gap-4 py-5"
                >
                    <!-- logo -->
                    @if ($siteLogo || $siteTitle || $siteTagline)
                        <livewire:site-branding :site_logo="$siteLogo"  :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle" :show_site_tagline="$showSiteTagline" :site_logo_width="$siteLogoWidth" :show_link_logo="$showLinkLogo" :link_logo_url="$linkLogoUrl"/>
                    @endif
                    <!-- contact & social icon -->
                    <div
                        class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                    >
                        @if ($contact_email || $contact_phone)
                            <livewire:header.contact :contact_email="$contact_email" :contact_phone="$contact_phone"  :mobile_button="false"  :linkWhatsapp="$linkWhatsapp"/>
                        @endif
                        <livewire:header.social-icon :social_icons="$social_icons" :social_icon_urls="$social_icon_urls"/>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="bg-[rgb(var(--mainHeaderBackgroundColor))] py-4 lg:py-0">
        <div class="container-1320 mx-auto">
            <div class="">
                <div
                    class="hidden lg:flex lg:items-center lg:justify-between lg:gap-x-8 {{$button_label ? '' : 'py-3'}}"
                >
                    <div class="py-3"><livewire:header.navigation :navigations="$navigations" :layout="$render_page"/></div>
                    @if ($button_label)
                        <div class="flex-shrink-0"><livewire:header.button :button_label="$button_label" :button_url="$button_url ?? '#'" /></div>
                    @endif
                </div>
            </div>
            <livewire:header.mobile-navigation
                :mobileNavigations="$navigations"
                :site_logo="$siteLogo"
                :site_logo_width="$siteLogoWidth"
                :site_title="$siteTitle"
                :site_tagline="$siteTagline"
                :show_site_title="$showSiteTitle"
                :show_site_tagline="$showSiteTagline"
                :contact_email="$contact_email"
                :contact_phone="$contact_phone"
                :button_label="$button_label"
                :button_url="$button_url"
                :social_icons="$social_icons"
                :social_icon_urls="$social_icon_urls"
                :linkWhatsapp="$linkWhatsapp"
                :show_link_logo="$showLinkLogo"
                :link_logo_url="$linkLogoUrl"
            />
        </div>
    </div>
    @if ($stickyMenu)
        <x-sticky-header>
            <nav class="hidden lg:flex items-center justify-between gap-x-10 gap-y-5 flex-wrap" aria-label="Global">
                <div class="flex" >
                    @if ($siteLogo || $siteTitle || $siteTagline)
                        <livewire:site-branding :site_logo="$siteLogo" :sticky_menu="true" :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle" :show_site_tagline="$showSiteTagline" :site_logo_width="$siteLogoWidth" :show_link_logo="$showLinkLogo" :link_logo_url="$linkLogoUrl"/>
                    @endif
                </div>
                <div class="flex-1 max-w-fit"><livewire:header.navigation :navigations="$navigations" :layout="$render_page" :sticky_menu="true"/></div>
            </nav>
            <livewire:header.mobile-navigation
                :mobileNavigations="$navigations"
                :site_logo="$siteLogo"
                :site_logo_width="$siteLogoWidth"
                :site_title="$siteTitle"
                :site_tagline="$siteTagline"
                :show_site_title="$showSiteTitle"
                :show_site_tagline="$showSiteTagline"
                :contact_email="$contact_email"
                :contact_phone="$contact_phone"
                :button_label="$button_label"
                :button_url="$button_url"
                :social_icons="$social_icons"
                :social_icon_urls="$social_icon_urls"
                :linkWhatsapp="$linkWhatsapp"
                :show_link_logo="$showLinkLogo"
                :link_logo_url="$linkLogoUrl"
            />
        </x-sticky-header>
    @endif
</header>