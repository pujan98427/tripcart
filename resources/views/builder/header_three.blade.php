
@section('meta')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $siteFavicon }}">
@endsection
<header id="userBlockLayout-{{$componentIndex}}" class='site-header header-three' x-ref="header" >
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
    <div class="bg-[rgb(var(--topHeaderBackgroundColor))] header-section hidden lg:block">
        <div class="container-1320 mx-auto">
            <div class="flex items-center justify-between flex-wrap gap-4">
                @if ($contact_email || $contact_phone)
                    <livewire:header.contact :contact_email="$contact_email" :contact_phone="$contact_phone"  :mobile_button="false"  :linkWhatsapp="$linkWhatsapp"/>
                @endif
                <div class="">
                    @if ($button_label)
                        <livewire:header.button :button_label="$button_label" :button_url="$button_url ?? '#'" />
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="bg-[rgb(var(--mainHeaderBackgroundColor))] py-5">
        <div class="container-1320 mx-auto">
            <div
                  
                class="hidden lg:flex items-center justify-between gap-x-10 gap-y-5 flex-wrap"
            >
                @if ($siteLogo || $siteTitle || $siteTagline)
                    <livewire:site-branding :site_logo="$siteLogo" :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle" :show_site_tagline="$showSiteTagline" :site_logo_width="$siteLogoWidth" :show_link_logo="$showLinkLogo" :link_logo_url="$linkLogoUrl"/>
                @endif
                <div class="flex-1 max-w-fit"><livewire:header.navigation :navigations="$navigations" :layout="$render_page"/></div>
                @if($social_icons)
                    <livewire:header.social-icon :social_icons="$social_icons" :social_icon_urls="$social_icon_urls"/>
                @endif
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