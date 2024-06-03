@push('styles')
    <style>
        :root{
            --heading-h1-size: {{$h1Size}};
            --heading-h2-size: {{$h2Size}};
            --heading-h3-size: {{$h3Size}};
            --heading-h4-size: {{$h4Size}};
            --heading-h5-size: {{$h5Size}};
            --heading-h6-size: {{$h6Size}};
            --text-base: {{$bodyTextSize}};
            --tripCart-fontFamily: {{$bodyFontFamily}};
            --tripCart-heading-fontFamily: {{$headingFontFamily}};
            --button-font-size: {{$btnFontSize}};
            --button-border-radius-top: {{$btnBorderRadiusTop}};
            --button-border-radius-right: {{$btnBorderRadiusRight}};
            --button-border-radius-bottom: {{$btnBorderRadiusBottom}};
            --button-border-radius-left: {{$btnBorderRadiusLeft}};
            --button-font-color: {{$btnFontColor}};
            --button-bg-color: {{$btnBgColor}};
            --button-border-color: {{$btnBorderColor}};
            --button-hover-font-color: {{$btnHoverFontColor}};
            --button-hover-bg-color: {{$btnHoverBgColor}};
            --button-hover-border-color: {{$btnHoverBorderColor}};
            --base-color-100: {{$headingColor}};
            --base-color-70: {{$bodyColor}};
            --primary-color-100: {{$brandColor}};
            --scroll-to-top-bg: {{$scrollToTopBgColor}};
            --scroll-to-top-size: {{$scrollToTopSize}};
            --scroll-to-top-right-offset: {{$scrollToTopRightOffset}};
            --scroll-to-top-bottom-offset: {{$scrollToTopBottomOffset}};
        }

        .has-children:hover>.sub-menu {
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
            transition: max-height .3s ease-in-out;
        }

        .mobile-menu ul ul {

            margin-left: 15px;
            transition: max-height .3s ease-in-out;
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
        .site-header {
            --siteTitleFontSize:{{ $siteTitleFont }};
            --siteTaglineFontSize:{{$siteTaglineFont}};
            --siteNavigationMenuFontSize:{{$siteNavigationMenuFont}};
            --siteTitleColor:{{ $siteTitleColor }};
            --siteTaglineColor:{{ $siteTaglineColor }};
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
@endpush

<header class="relative site-header">
    <div class="hidden lg:block bg-[rgb(var(--topHeaderBackgroundColor))]">
        <div class="container-1320 mx-auto">
            <div
                class="flex items-center justify-between flex-wrap gap-4 py-5"
            >
                <!-- logo -->
                @if ($siteLogo || $siteTitle || $siteTagline)
                    <livewire:site-branding :site_logo="$siteLogo" :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle" :show_site_tagline="$showSiteTagline" />
                @endif
                <!-- contact & social icon -->
                <div
                    class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                >
                    @if ($contact_email || $contact_phone)
                        <livewire:header.contact :contact_email="$contact_email" :contact_phone="$contact_phone" />
                    @endif
                    <livewire:header.social-icon :social_icons="$social_icons" :social_icon_urls="$social_icon_urls"/>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-[rgb(var(--mainHeaderBackgroundColor))]">
        <div class="container-1320 mx-auto">
            <div class=" {{ $button_url?'':'py-3' }}">
                <div
                    class="hidden lg:flex lg:items-center lg:justify-between lg:gap-x-8"
                >
                    <livewire:header.navigation :navigations="$navigations" :layout="$render_page"/>
                    @if ($button_label)
                        <livewire:header.button :button_label="$button_label" :button_url="$button_url" />
                    @endif
                </div>
            </div>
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