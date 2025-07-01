<div class="flex items-center flex-wrap gap-2 ">
    @if(!blank($social_icons))
        @foreach ($social_icons as $social_icon)
            @php
                $icon = [
                    'facebook' => 'FacebookSvg',
                    'twitter(X)' => 'TwitterSvg',
                    'instagram' => 'InstagramSvg',
                    'linkedin' => 'LinkedInSvg',
                    'youtube' => 'YoutubeSvg',
                    'tripadvisor' => 'TripadvisorSvg',
                    'trustpilot' => 'TrustpilotSvg'
                ];
                $svgIcon = $icon[$social_icon] ?? null;
            @endphp
            <figure class="basis-7">
                @if ($svgIcon)
                    <a
                        class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--socialIconColor))] text-[rgb(var(--socialIconColor))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] social-icons"
                        href="{{ $social_icon_urls->$social_icon->value }}"
                        target="_blank"
                        aria-label="{{ $social_icon }}"
                    >
                        <x-svgs.{{$svgIcon}} />
                    </a>
                @endif
            </figure>
        @endforeach
    @endif
</div>
