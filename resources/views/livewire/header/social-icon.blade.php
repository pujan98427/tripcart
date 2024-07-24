<div class="header-icon flex items-center gap-8 text-lg socials">
    @foreach ($social_icons as $social_icon)
        @php
            $iconMapping = [
                'facebook' => 'FacebookSvg',
                'twitter(X)' => 'TwitterSvg',
                'instagram' => 'InstagramSvg',
                'linkedin' => 'LinkedInSvg',
                'youtube' => 'YoutubeSvg',
                'tripadvisor' => 'TripadvisorSvg',
                'trustpilot' => 'TrustpilotSvg'
            ];
            $svgComponent = $iconMapping[$social_icon] ?? null;
        @endphp
        @if ($svgComponent)
            <a
                class="{{$mobile_button?'':'text-[rgb(var(--socialIconColor))]'}} hover:text-[rgb(var(--primary-color-100))] text-sm"
                target="_blank"
                href="{{ $social_icon_urls->$social_icon->value }}"
                aria-label="{{ $social_icon }}"
            >
                <x-svgs.{{ $svgComponent }} />
            </a>
        @endif
    @endforeach
</div>
