@section('meta')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $siteFavicon }}">
@endsection
<header id="userBlockLayout-{{ $componentIndex }}" class="relative site-header" x-ref="header">
    <style>
        [id="userBlockLayout-{{ $componentIndex }}"] {
            --siteTitleFontSize: {{ $siteTitleFont }};
            --siteTaglineFontSize: {{ $siteTaglineFont }};
        }
    </style>
    <div class="py-4  border-b border-base-20 bg-white">
        <div
            class="flex items-center  gap-4 container-1320 mx-auto {{ $siteLogo || $siteTitle || $siteTagline ? 'justify-between' : 'justify-end' }} ">
            @if ($siteLogo || $siteTitle || $siteTagline)
                <livewire:site-branding :site_logo="$siteLogo" :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle"
                    :show_site_tagline="$showSiteTagline" :site_logo_width="$siteLogoWidth" />
            @endif
            <div class="  text-alert-green inline-flex flex-nowrap item-center whitespace-nowrap  gap-2">
                <span class="self-center">
                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M17 10.9579V8.95789C17 6.19646 14.7614 3.95789 12 3.95789C9.23858 3.95789 7 6.19646 7 8.95789V10.9579M12 15.4579V17.4579M8.8 21.9579H15.2C16.8802 21.9579 17.7202 21.9579 18.362 21.6309C18.9265 21.3433 19.3854 20.8843 19.673 20.3199C20 19.6781 20 18.838 20 17.1579V15.7579C20 14.0777 20 13.2376 19.673 12.5959C19.3854 12.0314 18.9265 11.5725 18.362 11.2849C17.7202 10.9579 16.8802 10.9579 15.2 10.9579H8.8C7.11984 10.9579 6.27976 10.9579 5.63803 11.2849C5.07354 11.5725 4.6146 12.0314 4.32698 12.5959C4 13.2376 4 14.0777 4 15.7579V17.1579C4 18.838 4 19.6781 4.32698 20.3199C4.6146 20.8843 5.07354 21.3433 5.63803 21.6309C6.27976 21.9579 7.11984 21.9579 8.8 21.9579Z"
                            stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                {{ $translations['Secure Payment'] }}
            </div>
        </div>
    </div>
</header>
