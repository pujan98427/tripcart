<div class="flex items-center   gap-2 ">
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
        <figure class="basis-7">
            @if ($svgComponent)
                <a
                    class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                    href="{{ $social_icon_urls->$social_icon->value }}"
                >
                    <x-svgs.{{ $svgComponent }} />
                </a>
            @endif
        </figure>
    @endforeach
</div>