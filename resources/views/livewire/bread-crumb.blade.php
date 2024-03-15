<div class="text-[rgb(var(--base-color-100))] text-sm mt-8 hidden lg:block ">
    @foreach($breadcrumbs as $breadcrumb)
        @if($breadcrumb['url'])
            <span class="inline-block align-middle">
                <a class="text-[rgb(var(--base-color-60))] hover:text-[rgb(var(--primary-color-100))]" href="{{ $breadcrumb['url'] }}">
                    {{ $breadcrumb['label'] }}
                </a>
            </span>
            @if (!$loop->last)
                @if ($breadcrumb_settings['separator']=='slash_divider')
                <span class=" text-[rgb(var(--base-color-40))] mx-1.5 inline-block relative top-1">
                    <x-svgs.SlashDividerSvg />
                </span>
                @else
                     
                <span class="rotate-90 text-[rgb(var(--base-color-40))] mx-1.5 inline-block">
                        <x-svgs.ChevronDownSvg class=""/>
                </span>
                @endif
            @endif
        @else
            <span class="inline-block align-middle font-medium text-[rgb(var(--base-color-100))] ">
                <span>{{ $breadcrumb['label'] }}</span>
            </span>
        @endif
    @endforeach
</div>
