<div class="navigation widget">
    <div class="space-y-6">
        <h2 class="widget-title text-[rgb(var(--footerTextColor))] text-tc_xl">{{ $navigation_title }}</h2>
        <ul class="footer-menu text-[rgb(var(--footerTextColor))] text-tc_sm space-y-5">
            @if (isset($navigations) and !blank($navigations))
                @foreach ($navigations as $navigation)
                    <li>
                        <a href="{{ $navigation['link'] ? trailSlash($navigation['link']) : ($navigation['custom_link'] ?: '#') }}"
                            aria-label="link" class="hover:text-[rgb(var(--primary-color-100))]">{{ $navigation['name'] }}
                        </a>
                    </li>
                @endforeach
            @endif
        </ul>
    </div>
</div>
