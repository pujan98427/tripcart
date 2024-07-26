<div class="flex max-[767px]:justify-between text-tc_xs dest-list"  x-data="{showMoreData: false}"  [x-cloak]>
    @if ($showLabel)
        <strong class="font-semibold flex-[0_0_110px] ">Destinations:</strong>
    @endif
    <span id="destinations-show-less-{{$tripId}}" :class="showMoreData ? 'hidden' : ''">
            @foreach ($destinations->slice(0,3) as $destination)
            <a href='{{ "/$seoDestinationSlug/$destination->slug/" }}' aria-label="link" class="text-tc_sm hover:text-[rgb(var(--primary-color-100))]">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach

        @if ($destinations->count() > 3)
            @php
                $remainingCount = $destinations->count()-3;
            @endphp
            <button
                class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                x-on:click="showMoreData = !showMoreData">
                    +{{ $remainingCount }} more
                </button>
        @endif
    </span>

    <span id="destinations-show-more-{{$tripId}}" :class="showMoreData ? '' : 'hidden'"

    >
            @foreach ($destinations as $destination)
            <a href='{{ "/$seoDestinationSlug/$destination->slug/" }}' class="text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)]">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach
            <button
                class="admin text-tc_sm text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                x-on:click="showMoreData = !showMoreData">
                show less
            </button>
    </span>
</div>

