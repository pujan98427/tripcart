@push('styles')
    <style>
        .has-children:hover>.sub-menu {
            opacity: 1;
            visibility: visible;
        }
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
@endpush
@section('meta')
<link rel="icon" type="image/png" sizes="32x32" href="{{ $siteFavicon }}">
@endsection
<header class="relative site-header" >
    <div class="bg-[rgb(var(--topHeaderBackgroundColor))] hidden md:block {{ $button_url?'':'py-3' }}">
        <div class="container-1320 mx-auto">
            <div class="flex items-center justify-between flex-wrap gap-4">
                @if ($contact_email || $contact_phone)
                    <livewire:header.contact :contact_email="$contact_email" :contact_phone="$contact_phone" />
                @endif
                <div class="flex items-center gap-8">
                    <livewire:header.social-icon :social_icons="$social_icons" :social_icon_urls="$social_icon_urls"/>
                    @if ($button_label)
                        <livewire:header.button :button_label="$button_label" :button_url="$button_url" />
                    @endif
                </div>

            </div>
        </div>
    </div>
    <div class="bg-[rgb(var(--mainHeaderBackgroundColor))]">
        <div class="container-1320 mx-auto">
            <nav class="hidden lg:flex items-center justify-between  py-4 " aria-label="Global">
                <div class="flex lg:flex-1 " >
                    @if ($siteLogo || $siteTitle || $siteTagline)
                        <livewire:site-branding :site_logo="$siteLogo" :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle" :show_site_tagline="$showSiteTagline" />
                    @endif
                </div>
                <livewire:header.navigation :navigations="$navigations" :layout="$render_page"/>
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
