 <div class=" text-tc_xs   block breadcrumb">
    @foreach($breadcrumbs as $breadcrumb)
        @if (!$loop->last)
            <span class="inline-block first-letter:uppercase align-middle">
                <a class="hover:text-[rgb(var(--primary-color-100))]  label" href="{{ $breadcrumb['url'] }}" aria-label="{{ $breadcrumb['label'] }}">
                    {{ $translations[($breadcrumb['label'])] ?? str_replace('-', ' ', $breadcrumb['label']) }}
                </a>
            </span>            
            @if ($breadcrumb_settings['separator']=='slash_divider')
            <span class=" opacity-50 mx-1.5 breadcrumb-icon inline-block relative top-1">
                <x-svgs.SlashDividerSvg />
            </span>
            @else                     
            <span class="rotate-90 opacity-50 breadcrumb-icon mx-1.5 inline-block">
                    <x-svgs.ChevronDownSvg class=""/>
            </span>
            @endif
        @else
            <span class="inline-block align-middle font-medium first-letter:uppercase  label text-[rgb(var(--base-color-100))]">
                <span>{{ $translations[($breadcrumb['label'])] ?? str_replace('-', ' ', $breadcrumb['label']) }}</span>
            </span>
        @endif
    @endforeach
</div>
