@push("styles")
    <style>
        .has-children:hover > .sub-menu {
            opacity: 1;
            visibility: visible;
        }

        .desktop-menu ul ul {
            left: 100%;
            right: auto;
            top: 0;
        }

        .mobile-menu,
        .mobile-menu ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .mobile-menu ul {
            margin-left: 15px;
            transition: max-height 0.3s ease-in-out;
        }

        .mobile-menu ul ul {
            margin-left: 15px;
            transition: max-height 0.3s ease-in-out;
        }

        .mobile-menu li ul {
            max-height: 0 !important;
            transition: max-height 0.5s ease-in-out;
            animation-iteration-count: infinite;
            animation-direction: alternate;
        }

        .mobile-menu ul ul ul {
            margin-left: 15px;
            transition: max-height 0.3s ease-out;
        }

        .mobile-menu .sub-menu.show-list {
            max-height: 500px !important;
            transition: max-height 0.5s ease-in-out;
            animation-iteration-count: infinite;
            animation-direction: alternate;
        }
    </style>
@endpush
@section('meta')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $siteFavicon }}">
@endsection
<header  id="userBlockLayout-{{$componentIndex}}" class="relative site-header">
    <style>
        [id="userBlockLayout-{{$componentIndex}}"] {
                --siteTitleFontSize:{{ $siteTitleFont }};
                --siteTaglineFontSize:{{$siteTaglineFont}};
                --siteNavigationMenuFontSize:{{$siteNavigationMenuFont}};
                --siteTitleColor:{{ $siteTitleColor }};
                --siteTaglineColor:{{ $siteTaglineColor }};
                --navigationMenuColor:{{ $navigationMenuColor }};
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
    <div class="bg-[rgb(var(--topHeaderBackgroundColor))]  hidden md:block">
        <div class="container-1320 mx-auto">
            <div class="flex items-center justify-between flex-wrap gap-4 py-5">
                @if ($siteLogo || $siteTitle || $siteTagline)
                    <livewire:site-branding :site_logo="$siteLogo" :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle" :show_site_tagline="$showSiteTagline" />
                @endif
                <div class="flex items-center gap-4">
                    @if ($contact_email || $contact_phone)
                        <livewire:header.contact :contact_email="$contact_email" :contact_phone="$contact_phone" />
                    @endif
                    <div class="">
                        @if ($button_label)
                            <livewire:header.button radius="true" :button_label="$button_label" :button_url="$button_url" />
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-[rgb(var(--mainHeaderBackgroundColor))]">
        <div class="container-1320 mx-auto">
            <nav aria-label="Global" class="flex items-center justify-between">
                <livewire:header.navigation :navigations="$navigations" :layout="$render_page"/>
                <div class="hidden lg:flex items-center gap-8 text-lg">
                    <livewire:header.social-icon :social_icons="$social_icons" :social_icon_urls="$social_icon_urls"/>
                </div>
            </nav>
            <livewire:header.mobile-navigation
                :mobileNavigations="$navigations"
                :site_logo="$siteLogo"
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
            />
        </div>
    </div>
</header>
