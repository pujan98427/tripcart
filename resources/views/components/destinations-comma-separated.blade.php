

<div class="flex max-[767px]:justify-between md:items-center  dest-list "  x-data="{showMoreData: false}"  [x-cloak]>
    @if ($showLabel)
        <span class="font-semibold  {{$class}} flex-[0_0_110px] ">Destinations:</span>
    @endif
    <span id="destinations-show-less-{{$tripId}}" :class="showMoreData ? 'hidden' : ''">
            @foreach ($destinations->slice(0,3) as $destination)
            <a href='{{ "/$seoDestinationSlug/$destination->slug/" }}' aria-label="link" class="{{$class}} hover:text-[rgb(var(--primary-color-100))]">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach

        @if ($destinations->count() > 3)
            @php
                $remainingCount = $destinations->count()-3;
            @endphp
            <button
                class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal {{$class}}"
                x-on:click="showMoreData = !showMoreData">
                    +{{ $remainingCount }} more
                </button>
        @endif
    </span>

    <span id="destinations-show-more-{{$tripId}}" :class="showMoreData ? '' : 'hidden'"

    >
            @foreach ($destinations as $destination)
            <a href='{{ "/$seoDestinationSlug/$destination->slug/" }}' class="{{$class}} hover:text-[rgba(var(--primary-color-100),0.9)]">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach
            <button
                class="admin {{$class}} text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)]  font-normal"
                x-on:click="showMoreData = !showMoreData">
                show less
            </button>
    </span>
</div>

